@extends('layouts.main')

@section('title', 'Create Questionnaire')

@section('content')
    <main class="mx-auto px-36 py-6 h-full w-full">
        <form action="" method="POST">
        @csrf
            <div class="flex flex-col gap-3">
                <input class="border rounded px-2 py-1 w-full" type="text" name="title" id="title" placeholder="Insert your title" ></input>
                <textarea class="border rounded px-2 py-1 w-full" type="text" name="description" id="description" placeholder="Insert your description" ></textarea>
            </div>
            <div>
                <div>
                    <p class="text-lg" >Create your own questions?</p>
                    <input type="checkbox" name="create_own" id="create_own">
                    <div class="flex flex-col">
                        <label for="number">How many questions do you want?</label>
                        <input type="number" name="number" id="number" placeholder="Ex: 10" ></input>
                        <label for="">Which categories do you want it to have?</label>
                        <div class="relative w-64">
                        <input id="search" placeholder="Select categories..." class="border rounded px-3 py-2 w-full" autocomplete="off" />
                        <ul id="dropdown" class="border border-t-0 rounded-b shadow bg-white max-h-48 overflow-auto absolute w-full z-10 hidden"></ul>
                        <div id="selected" class="flex flex-wrap gap-1 mt-2"></div>
                        </div>
                    </div>
                </div>
                    <div>
                        <p class="text-lg">Create Questions</p>
                    </div>

            </div>

        </form>
    </main>    
    <script src="/js/autocomplete.js"></script>
@endsection
