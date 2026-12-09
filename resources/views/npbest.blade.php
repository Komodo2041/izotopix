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
    </tr>
    @foreach ($elements AS $el)
    <tr>
        <th>{{ $p[$el["z"]]}}</th>
        <th>{{$el["n"]}}</th>
        <th>{{$el["z"]}}</th>
        <th>{{ $el["n"] / $el["z"]}}</th>
    </tr>
    @endforeach
</table>






@endsection('content')