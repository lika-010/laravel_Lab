@extends('layouts.app')

@section('title', 'Create Student')

@section('parent', 'Students')

@section('page', 'Create Student UI')

@section('content')

<div class="max-w-4xl space-y-6">

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Create Student
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                This form practices Blade includes and UI structure.
            </p>
        </div>

        <x-button :href="route('students.index')" variant="secondary">
            Back
        </x-button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6">

        <form action="{{ route('students.index') }}"
              method="GET"
              class="space-y-6">

            @include('pages.students.partials.form')

            <div class="flex justify-end gap-3">
                <x-button :href="route('students.index')" variant="secondary">
                    Cancel
                </x-button>

                <button type="submit"
                        class="bg-primary hover:bg-secondary text-white px-5 py-2 rounded-full transition">
                    Save UI Only
                </button>
            </div>

        </form>

    </div>

</div>

@endsection