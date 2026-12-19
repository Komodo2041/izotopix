<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Elements;
use App\Models\Izotopics;


class ElementsController extends Controller
{
    public function addElement(Request $request)
    {
        $data = [];
        $data['z'] = $request->input('z', 100);
        $data['columns'] = $request->input('columns', 1);
        $data['rows'] = $request->input('rows', 1);
        $data['name'] = $request->input('name', "");
        $data['short'] = $request->input('short', "");
        $data['istab'] = $request->input('istab', 1);
        $save =  $request->input('save');
        if ($save) {

            $validator = Validator::make($data, [
                'z' => [
                    'required',
                    'integer',
                    function ($attribute, $value, $fail) {
                        $exists = Elements::where('z', $value)->exists();
                        if ($exists) {
                            $fail("Pierwiastek o liczbie Z {$value} już istnieje w bazie danych.");
                        }
                    },
                ],
                'rows' => 'required|int',
                'columns' => 'required|int',
                'name' => 'required|string',
                'short' => 'required|string',
            ]);

            if ($validator->fails()) {
                $validated = $validator->errors()->all();


                return view("addElem", ["data" =>  $data, 'errorforms' => implode(", ", $validated)]);
            } else {

                $validated = $validator->validated();
                $e = Elements::create($validated);
                return view("addElem", ["data" => $data, 'succesforms' => "Dodano nowy pierwiastek o id " . $e->id]);
            }
        }

        return view("addElem", ["data" => $data]);
    }

    public function list(Request $request)
    {

        $query = $request->input("q", "");
        $data = Elements::orderBy("z", "asc");
        if ($query != "") {
            $data = $data->where("short", "LIKE", "%" . $query . "%");
        }
        $data = $data->get();
        return view("listelements", ["data" => $data, "q" => $query]);
    }

    public function elementsDetails($id)
    {

        $element = Elements::where("z", $id)->first();
        if (!$element) {
            return redirect("/")->with('success', 'Nie znaleziono pierwiastka');
        }
        $izotopics = Izotopics::where("z", $id)->get();
        return view("elemShow", ["id" => $id, "element" => $element, "izotopics" => $izotopics]);
    }

    public function showallizotopics()
    {
        $elements = Elements::select("z", "name")->get()->pluck("name", "z")->toArray();

        $results = Izotopics::selectRaw("count(z) AS count, z, MAX(n) AS max, MIN(n) AS min ")->whereNotNull("abundance")->groupBy("z")->orderBy("count", "DESC")->get()->toArray();
        $stable = Izotopics::selectRaw("count(z) AS count, z")->where("is_stable", 1)->groupBy("z")->get()->pluck("count", "z")->toArray();


        return view("listizo", ["res" => $results, "elements" => $elements, "stable" => $stable]);
    }

    public function zwizo(Request $request)
    {

        $save =  $request->input('save');
        $data = [];
        $res = [];
        $bigreso = [];
        $part = [];
        $minmax = 0;
        for ($i = 0; $i < 10; $i++) {
            $data[$i] = ["s" => "", "n" => ""];
        }
        $all = 1;
        $shorts = Elements::pluck('z', 'short')->toArray();
        $flipShorts = array_flip($shorts);

        $abus = Izotopics::selectRaw("count(*) AS count, z ")->whereNotNull("abundance")->groupBy('z')->pluck("count", "z")->toArray();

        if ($save) {
            $data = $request->input('data');

            $izotopics = [];
            foreach ($data as $key => $record) {

                if (isset($shorts[$record["s"]]) && (int) $record['n'] > 0) {

                    $z = $shorts[$record['s']];
                    $all *= pow($abus[$z], $record['n']);
                    for ($k = 0; $k < $record['n']; $k++) {
                        $part[] = [$z, $abus[$z]];
                    }

                    $izotopics[$z] = Izotopics::select("abundance", 'n')->whereNotNull("abundance")->where("z", $z)->get()->toArray();
                } else {
                    $data[$key]["s"] = "";
                    $data[$key]["n"] = "";
                }
            }

            if ($all > 1) {
                for ($i = 0; $i < $all; $i++) {
                    $numbers = $this->getNumbersIzo($i, $all, $part);
                    $res[] = $this->getNewRecordIzo($part, $numbers, $izotopics, $flipShorts);
                }
            }

            foreach ($res as $recordo) {
                if (isset($bigreso[$recordo[3]])) {
                    $bigreso[$recordo[3]][1] += $recordo[1];
                } else {
                    $bigreso[$recordo[3]] = $recordo;
                }
            }

            usort($bigreso, function ($a, $b) {
                return $b[0] <=> $a[0];
            });
            $minmax = $bigreso[0][0] / $bigreso[count($bigreso) - 1][0];

            return view("zwizo", ["data" => $data, "all" => $all, "bigreso" => $bigreso, "minmax" => $minmax]);
        }


        return view("zwizo", ["data" => $data, "all" => $all, "bigreso" => $bigreso, "minmax" => $minmax]);
    }

    private function getNumbersIzo($ix, $all, $part)
    {
        $max = count($part);
        $res = [];
        for ($i = 0; $i < $max; $i++) {
            $nr = $part[$i][1];
            $small = floor($all / $nr);
            $res[] = (int) floor($ix / $small);
            $ix = $ix % $small;
            $all = $small;
        }
        return $res;
    }

    private function getNewRecordIzo($part, $numbers, $izotopics, $flipShorts)
    {
        $max = count($part);
        $sum = 0;
        $used = [];
        $proc = 1;

        for ($i = 0; $i < $max; $i++) {
            $z = $part[$i][0];
            $n = $izotopics[$z][$numbers[$i]]["n"];
            $proc *= $izotopics[$z][$numbers[$i]]["abundance"] / 100;
            $s = $z + $n;
            $name = $flipShorts[$z];
            $used[] = $name . $s;
            $sum += $s;
        }
        sort($used);
        $name = implode("-", $used);
        return [$sum, $proc, $used, $name];
    }

    public function allizo(Request $request)
    {
        $getOne =  $request->input('getOne', 0);
        $elements = Elements::select("z", "name")->get()->pluck("name", "z")->toArray();

        $res = [];
        for ($i = 1; $i <= 83; $i++) {
            $res[$i] = Izotopics::whereNotNull("abundance")->where("z", $i)->get()->toArray();
        }

        return view("allzio", ["res" => $res, "el" =>  $elements, "tryb" => $getOne]);
    }
}
