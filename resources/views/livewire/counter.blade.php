<div>
    <h1>{{ $title }}</h1>
    <p>{{ $deskripsi }}</p>

        <div class="bg-light d-flex 
        justify-content-center align-items-center">
        <div>
            <h1 class="display-4">{{$counter}}</h1>
            <div class="mt-3">
                <button wire:click='decrement()'>-</button>
                <button wire:click='clear()'>Reset</button>
                <button wire:click='increment()'>+</button>
            </div>
        </div>
    </div>
    <h1>{{$showtodo}}</h1>
    <input type="text" wire:model="todo" class="form controll">
    <button wire:click='savetodo()'>Save todo</button>

    <h1>{{$liveword}}</h1>
    <input type="text" wire:model.live='liveword'>
</div>
