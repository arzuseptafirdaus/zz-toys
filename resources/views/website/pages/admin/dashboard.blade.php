@extends('website.layouts.admin.dashboard-layouts.central')
@section('title', 'ZZ Toys | Admin Dashboard')
@section('header_title', 'Dashboard Overview')

@section('content')
    {{-- Panel 1: Dashboard (Sapaan & Rules Admin) --}}
    <div id="panel-dashboard" class="admin-panel">
        @include('website.components.admin.dashboard-components')
    </div>

    {{-- Panel 2: Data Users --}}
    <div id="panel-users" class="admin-panel d-none">
        @include('website.components.admin.data-users-components')
    </div>

    {{-- Panel 3: Data Event --}}
    <div id="panel-events" class="admin-panel d-none">
        @include('website.components.admin.data-event-components')
    </div>

    {{-- Panel 4: Data Product --}}
    <div id="panel-products" class="admin-panel d-none">
        @include('website.components.admin.data-product-components')
    </div>
@endsection