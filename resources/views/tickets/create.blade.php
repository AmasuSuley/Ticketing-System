<x-app-layout>
    <x-slot name="header">Create Ticket</x-slot>

    <div class="p-6">
        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <label>Title:</label>
            <input type="text" name="title" class="border rounded w-full p-2" required>

            <label>Description:</label>
            <textarea name="description" class="border rounded w-full p-2" required></textarea>

            <label>Assign to Agent:</label>
        <select name="assigned_to" class="border rounded w-full p-2">
    <option value="">-- Select Agent --</option>
    @foreach($agents as $agent)
        <option value="{{ $agent->user->id }}">{{ $agent->user->name }}</option>
    @endforeach
</select><br>

            <label>Priority:</label>
            <select name="priority" class="border rounded w-full p-2">
                @foreach ($priorities as $p)
                    <option value="{{ $p }}">{{ ucfirst($p) }}</option>
                @endforeach
            </select>

           

            <button type="submit" class="bg-green-500 text-blue px-4 py-2 mt-3 rounded">Save</button>
        </form>
    </div>
</x-app-layout>
