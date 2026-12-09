@extends('template2')
@section('content')

<h3>Izotopix</h3>
<div class="mt">
    <a href="/elements" class="btn btn-info">Pierwiastki Lista</a>
    <a href="/serge" class="btn btn-info">Wykres Serga</a>
    <a href="/serge82" class="btn btn-info">Wykres Serga 82</a>
    <a href="/npbest" class="btn btn-info">Stosunek N do P</a><br />
</div>


<table id="legend">
    <tr>
        <td class="black">&nbsp;</td>
        <td>Stabilne</td>
    </tr>
    <tr>
        <td class="blue">&nbsp;</td>
        <td>1 miliard lat</td>
    </tr>
    <tr>
        <td class="orange">&nbsp;</td>
        <td>1 milion</td>
    </tr>
    <tr>
        <td class="red">&nbsp;</td>
        <td>100 tysiecy lat</td>
    </tr>
    <tr>
        <td class="oma">&nbsp;</td>
        <td>10 tysięcy lat</td>
    </tr>

</table>

<table id="serge">
    <tr>
        <td>N\Z</td>
        @for ($j = 1; $j <= 120; $j++)
            <td>
            {{$j}}
            </td>
            @endfor
    </tr>
    @for ($i = 0; $i <= 200; $i++)
        <tr>
        <td>{{$i}}</td>
        @for ($j = 1; $j <= 120; $j++)
            @php
            $classes=[];
            if (isset($res[$j][$i]) && $res[$j][$i]==1) {
            $classes[]="black" ;
            } elseif (isset($res2[$j][$i]) && $res2[$j][$i]==1) {
            $classes[]="blue" ;
            } elseif (isset($res3[$j][$i]) && $res3[$j][$i]==1) {
            $classes[]="orange" ;
            } elseif (isset($res4[$j][$i]) && $res4[$j][$i]==1) {
            $classes[]="red" ;
            } elseif (isset($res5[$j][$i]) && $res5[$j][$i]==1) {
            $classes[]="oma" ;
            }

            if (in_array($i, [8,20,28,50,82, 126]) || in_array($j, [8,20,28,50,82, 126])) {
            $classes[]="magic" ;
            }

            $classes=implode(" ", $classes);
            @endphp
            <td class=" {{$classes}}"
            </td>
            @endfor
            </tr>
            @endfor

</table>





@endsection('content')