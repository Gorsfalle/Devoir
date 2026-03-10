@extends('layouts.app')

@section('content')

<h2 class="text-center mb-4">

Présentation de l'école la plume

</h2>

<div class="row">

<x-article
image="https://img.freepik.com/free-photo/kids-playing_23-2148108495.jpg"
title="Première activité"
text="Lorem ipsum dolor sit amet consectetur adipisicing elit."
url="#"
/>

<x-article
image="https://img.freepik.com/free-photo/children-reading_23-2148108500.jpg"
title="Deuxième activité"
text="Lorem ipsum dolor sit amet consectetur adipisicing elit."
url="#"
/>

<x-article
image="https://img.freepik.com/free-photo/music-class_23-2148108510.jpg"
title="Troisième activité"
text="Lorem ipsum dolor sit amet consectetur adipisicing elit."
url="#"
/>

</div>

@endsection