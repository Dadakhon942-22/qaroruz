@extends('layouts.app')
@section('title', 'Muqobil qo\'shish')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alternatives.index') }}">{{ __('messages.alternatives') }}</a></li>
    <li class="breadcrumb-item active">Yangi muqobil</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-10">
    <div class="card-base">
        <div class="card-header-bar">
            <h6><i class="bi bi-plus-circle me-2 text-primary"></i>{{ __('messages.new_alt') }}</h6>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('alternatives.store') }}">
                @csrf
                @php $scores = []; @endphp
                @include('alternatives._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>{{ __('messages.save') }}
                    </button>
                    <a href="{{ route('alternatives.index') }}" class="btn btn-outline-secondary">
                        {{ __('messages.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection