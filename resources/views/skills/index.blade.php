@extends('layouts.app')

@section('content')
    <h2 class="text-2xl mb-6 font-semibold">💡 Skills</h2>

    <div class="space-y-4 max-w-xl">
        @foreach($skills as $skill)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span>{{ $skill->name }}</span>
                    <span>{{ $skill->level }}%</span>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full"
                        style="width: {{ $skill->level }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
@endsection