@props(['data' => null])

@php $d = $data; @endphp
@if($d && !empty($d['results']))
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                    <th class="pb-2 font-medium">Record</th>
                    @foreach($d['resolvers'] as $resolver)
                        <th class="pb-2 font-medium">{{ $resolver }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                @php $recordTypes = ['A', 'AAAA', 'CNAME', 'MX', 'NS']; @endphp
                @foreach($recordTypes as $type)
                    <tr>
                        <td class="py-2 font-mono text-xs font-semibold text-brand-600 dark:text-brand-400">{{ $type }}</td>
                        @foreach($d['resolvers'] as $resolver)
                            <td class="py-2 text-xs">
                                @php $vals = $d['results'][$resolver][$type] ?? []; @endphp
                                @if(empty($vals))
                                    <span class="text-red-400">-</span>
                                @else
                                    @foreach($vals as $v)
                                        <span class="block font-mono text-xs truncate max-w-[120px]" title="{{ $v }}">{{ \Illuminate\Support\Str::limit($v, 15) }}</span>
                                    @endforeach
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="text-sm text-gray-400">No propagation data</p>
@endif
