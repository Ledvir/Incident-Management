<div class="border border-blue-300 bg-blue-50 rounded-md shadow-md">
    <div class="bg-blue-200 px-4 py-2 rounded-t-md">
        <h3 class="text-blue-800 font-semibold text-lg">Discussion</h3>
    </div>
    <div class="p-4">

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <ul class="space-y-4">
            @foreach($messages as $message)
            <li class="flex items-start">
                <div class="flex-shrink-0">
                    <a href="#">
                        <img src="{{ $message->user->avatarPath }}" alt="" class="w-10 h-10 rounded-full">
                    </a>
                </div>
                <div class="ml-4">
                    {{ $message->message }}
                    <small class="text-gray-500">{{ $message->user->name }} | {{ $message->created_at }} </small>
                    <hr class="my-2 border-gray-300">
                </div>
            </li>
            @endforeach
        </ul>
        
    </div>

    <div class="border-t border-gray-300 p-2">
        <form action="/messages" method="post">
            @csrf
            <input type="hidden" name="incident_id" value="{{ $incident->id }}">
            <div class="flex">
                <input type="text" class="flex-grow border border-gray-300 rounded-l-md px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" name="message" placeholder="Type a message...">
                <button class="bg-gray-200 text-gray-700 px-4 py-2 rounded-r-md hover:bg-gray-300 focus:outline-none focus:ring focus:ring-blue-300" type="submit">Send</button>
            </div>
        </form>
    </div>
</div>