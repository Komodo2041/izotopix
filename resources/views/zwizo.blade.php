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

    Ilość wariantów : {{$all}}<br />

    @if ($bigreso)
    Różnica Mas : {{$minmax}}<br />
    <table class="table">
        <tr>
            <th>Masa</th>
            <th>Proc</th>
            <th>Used</th>
        </tr>
        @foreach ($bigreso AS $record)
        <tr @if ($record[1]> 0.01) class="green" @endif >
            <td>{{$record[0]}}</td>
            <td>{{$record[1]}}</td>
            <td>{{$record[3]}}</td>
        </tr>
        @endforeach
    </table>
    <br /><br />

    @endif
</div>

@endsection('content')