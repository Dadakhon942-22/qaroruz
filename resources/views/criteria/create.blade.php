@extends('layouts.app')
@section('title', 'Mezon qo\'shish')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('criteria.index') }}">{{ __('messages.criteria') }}</a></li>
    <li class="breadcrumb-item active">{{ __('messages.new_criteria') }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-9">
    <div class="card-base">
        <div class="card-header-bar">
            <h6><i class="bi bi-plus-circle me-2 text-primary"></i>{{ __('messages.new_criteria') }}</h6>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('criteria.store') }}">
                @csrf
                @include('criteria._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>{{ __('messages.save') }}
                    </button>
                    <a href="{{ route('criteria.index') }}" class="btn btn-outline-secondary">
                        {{ __('messages.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection