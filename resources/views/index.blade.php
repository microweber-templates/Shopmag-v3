@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <module type="layouts" template="content/skin-1"/>
        <module type="layouts" template="content/skin-4"/>
        <module type="layouts" template="content/skin-5"/>
        <module type="layouts" template="titles/skin-2"/>
    </div>
@endsection
