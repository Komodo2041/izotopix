@extends('template')
@section('content')

<a href="/" class=" btn btn-primary"> Strona główna</button></a>
<h3>Dodaj Pierwiastek</h3>


@if (isset($errorforms) && $errorforms != "")
<div class="alert alert-danger" role="alert">
    {{$errorforms}}
</div>
@endif

@if (isset($succesforms) && $succesforms != "")
<div class="alert alert-success" role="info">
    {{$succesforms}}
</div>
@endif

<div class="container">
    <form action="" method="Post">
        @csrf

        <table>
            <tr>
                <th>Symbol</th>
                <th>Ilość</th>
            </tr>

            @for ($i = 0; $i < 10; $i++)
                <tr>
                <td>
                    <div class="form-group">

                        <input type="text" name="data[{{$i}}][s]" class="form-control" placeholder="" value="{{$data[$i]['s']}}">
                    </div>


                </td>
                <td>
                    <div class="form-group">

                        <input type="text" name="data[{{$i}}][n]" class="form-control" placeholder="" value="{{$data[$i]['n']}}">
                    </div>

                </td>
                </tr>

                @endfor
        </table>




        <div class="form-group">
            <input type="hidden" value="1" name="save" />
            <input type="submit" class="btn btn-info" value="Oblicz wielkośc cząsteczki" />
        </div>
    </form>
    <br />
    Możliwa ilość wyników: {{$all}} <br />
</div>

@endsection('content')