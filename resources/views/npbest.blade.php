@extends('template2')
@section('content')

<h3>Stosunek neutronów i protonów dla długo żyjących izotopów</h3>

<div class="mt">
    <a href="/elements" class="btn btn-info">Pierwiastki Lista</a>
    <a href="/serge" class="btn btn-info">Wykres Serga</a>
    <a href="/serge82" class="btn btn-info">Wykres Serga 82</a>

</div>

<table class="table">
    <tr>
        <th>Name</th>
        <th>N</th>
        <th>Z</th>
        <th>N/Z</th>
        <th>-</th>
    </tr>
    @foreach ($elements AS $el)
    <tr>
        <td>{{ $p[$el["z"]]}}</td>
        <td>{{$el["n"]}}</td>
        <td>{{$el["z"]}}</td>
        <td>{{ $el["n"] / $el["z"]}}</td>
        <td>{{ $el["n"] + $el["z"] }}</td>
    </tr>
    @endforeach
</table>






@endsection('content')