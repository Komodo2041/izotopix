@extends('template')
@section('content')

<a href="/" class=" btn btn-primary"> Strona główna</button></a>

<br /><br />
<h3>Izotopy występujące w przyrodzie</h3>
<br /><br />
<div class="container">

    @for ($i = 1; $i <= 83; $i++)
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


        @endfor
</div>

@endsection('content')