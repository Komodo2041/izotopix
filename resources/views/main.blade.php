@extends('template')
@section('content')

<h3>Izotopix</h3>

<a href="/elements" class="btn btn-info">Pierwiastki Lista</a>
<a href="/serge" class="btn btn-info">Wykres Serga</a>
<a href="/zwizo" class="btn btn-info">Waga związków</a>

<a href="/allizo" class="btn btn-info">Lista izotopów dostepnych w przyrodzie</a>


<div class="container">
    <table class="elemTable">
        @for ($i = 1; $i <= 7; $i++)
            <tr>
            @for ($j = 1; $j <= 18; $j++)
                <td @if (!isset($res[$i][$j])) class="noelem" @endif @if (isset($res[$i][$j]) && $res[$i][$j]['isstab']==0) class="orange" @endif>

                @if (isset($res[$i][$j]))
                <a class="elempier" href="/elementsDetails/{{$res[$i][$j]['z']}}">
                    {{$res[$i][$j]['z']}}<br />
                    {{$res[$i][$j]['short']}}<br />
                    <span class="small">{{$res[$i][$j]['name']}}</span>
                </a>
                @endif
                </td>
                @endfor
                </tr>
                @endfor
    </table>
    <br />
    <h4>Lantanowce</h4>
    <table class="elemTable">

        <tr>
            @for ($j = 1; $j <= 14; $j++)
                <td @if (isset($res[8][$j]) && $res[8][$j]['isstab']==0) class="orange" @endif>
                @if (isset($res[$i][$j]))
                <a class="elempier" href="/elementsDetails/{{$res[8][$j]['z']}}">
                    {{$res[8][$j]['z']}}<br />
                    {{$res[8][$j]['short']}}<br />
                    <span class="small">{{$res[8][$j]['name']}}</span>
                </a>
                @endif
                </td>
                @endfor
        </tr>

    </table>
    <br />
    <h4>Aktynowce</h4>
    <table class="elemTable">

        <tr>
            @for ($j = 1; $j <= 14; $j++)
                <td @if (isset($res[9][$j]) && $res[9][$j]['isstab']==0) class="orange" @endif>
                @if (isset($res[$i][$j]))
                <a class="elempier" href="/elementsDetails/{{$res[9][$j]['z']}}">
                    {{$res[9][$j]['z']}}<br />
                    {{$res[9][$j]['short']}}<br />
                    <span class="small">{{$res[9][$j]['name']}}</span>
                </a>
                @endif
                </td>
                @endfor
        </tr>

    </table>

</div>



@endsection('content')