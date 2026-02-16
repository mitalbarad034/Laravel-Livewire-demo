<div>

  <h1 class="text-3xl font-bold">Live Counter</h1>
  <p class="mt-4">Current Count: {{ $count }}</p>
  <button x-on:click="$wire.increment()" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded">Increment</button>
  <button x-on:click="$wire.decrement()" class="mt-4 bg-red-500 text-white px-4 py-2 rounded">Decrement</button>
</div>