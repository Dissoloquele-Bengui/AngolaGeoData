@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<x-actions.page-actions
    title="Dashboard"
    :breadcrumbs="[
        ['label' => 'Dashboard'],
    ]"
/>


@include('system.dashboard.'. 'dashboard_' . $roleSlug)


@endsection