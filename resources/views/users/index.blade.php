@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto mt-8">
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 text-lg font-semibold">
            Manage Users
        </div>
        <div class="p-6">
        
            {{ $dataTable->table() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
   {!! $dataTable->scripts() !!}
@endpush
