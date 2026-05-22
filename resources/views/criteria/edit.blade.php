@extends('layouts.app')
@section('title', __('messages.edit_criteria'))
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('criteria.index') }}">{{ __('messages.criteria') }}</a></li>
    <li class="breadcrumb-item active">{{ __('messages.tahrirlash') }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-9">
    <div class="card-base">
        <div class="card-header-bar">
            <h6><i class="bi bi-pencil me-2 text-warning"></i>{{ __('messages.edit_criteria') }}</h6>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('criteria.update', $criteria) }}">
                @csrf @method('PUT')
                @include('criteria._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-warning text-dark">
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