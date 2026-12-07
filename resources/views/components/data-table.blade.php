@props(['headers' => []])

<div class="overflow-x-auto rounded-xl border border-border-default bg-surface-container-lowest shadow-card">
    <table class="w-full text-sm text-left text-text-secondary">
        <thead class="text-xs text-on-surface-variant uppercase bg-surface-container-low border-b border-border-default">
            <tr>
                @foreach($headers as $header)
                    <th scope="col" class="px-5 py-3.5 font-semibold tracking-wider whitespace-nowrap">
                        {{ $header }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-border-default/60 text-text-primary">
            {{ $slot }}
        </tbody>
    </table>
</div>
