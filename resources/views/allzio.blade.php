@extends('template')
@section('content')

<a href="/" class=" btn btn-primary"> Strona główna</button></a>
<br /><br />


<a href="/allizo" class="btn @if ($tryb==0) btn-success @else btn-info @endif">Wszystkie</a>
<a href="/allizo?getOne=2" class="btn @if ($tryb==2) btn-success @else btn-info @endif">Pierwiastki z kilkoma izotopami</a>
<a href="/allizo?getOne=1" class="btn @if ($tryb==1) btn-success @else btn-info @endif">Tylko pojedyńczy izotop</a>
<br /><br />
<h3>Izotopy występujące w przyrodzie</h3>
<br /><br />

<div class="container">

    @for ($i = 1; $i <= 83; $i++)
        @if ($tryb==0 || ($tryb==1 && count($res[$i])==1) || ($tryb==2 && count($res[$i])>= 2) )
        <h4>{{$el[$i]}} ({{count($res[$i])}})</h4>
        <table class="table">
            <tr>
                <th>Masa</th>
                <th>N</th>
                <th>Proc</th>
                <th>Stabilny</th>
            </tr>
            @foreach ($res[$i] AS $record)
            <tr>
                <td>{{ $i + $record['n'] }}</td>
                <td>{{ $record['n']}}</td>
                <td>{{$record['abundance']}} %</td>
                <td>
                    @if ($record['is_stable']) TAK @else NIE @endif

                </td>
            </tr>
            @endforeach
        </table>
        @endif

        @endfor
</div>

@endsection('content')