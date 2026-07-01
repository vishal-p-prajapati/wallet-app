<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div> --}}

    <div>
        <p style="color:white"> Your Wallet Balance: {{ $user->wallet_amount }} </p>
        <br><br>
        <a href="{{ route('wallets.add') }}">
            <button style="color:white">Add Money</button>
        </a>
        <br><br>
        <a href="{{ route('wallets.withdraw') }}">
            <button style="color:white">Withdrawdd Money</button>
        </a>
        <br><br>
        <a href="{{ route('wallets.transfer') }}">
            <button style="color:white">Transfer Money</button>
        </a>
        <br><br>
    </div>

    <br><br>
    <p style="color:white"> Wallet History </p>
    <table>
        <th>
            <tr>Date</tr>
            <tr>Amount</tr>
            <tr>Receiver</tr>
            <tr>Type</tr>
        </th>
        @foreach ($histories as $history)
            <td>
                <tr>{{ $history->created_at ?: 'N/A' }}</tr>
                <tr>{{ $history->amount ?: '0' }}</tr>
                <tr>{{ $history->receiver ? $history->receiver->name : 'N/A' }}</tr>
                <tr>{{ $history->type ?:'N/A' }}</tr>
            </td>
        @endforeach
    </table>


</x-app-layout>


