@extends('layouts.app')

@section('header_title', 'Manage Reports')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-800">All Reported Incidents</h3>
                <p class="text-sm text-gray-500">Monitor and resolve neighborhood incidents.</p>
            </div>
        </div>
        
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Report</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Priority</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Reporter</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($reports as $report)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">{{ $report->title }}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">{{ $report->location }} | {{ \Carbon\Carbon::parse($report->datetime)->format('M d, Y') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full uppercase
                                {{ $report->type == 'crime' ? 'bg-red-100 text-red-600' : '' }}
                                {{ $report->type == 'accident' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                {{ $report->type == 'suspicious' ? 'bg-purple-100 text-purple-600' : '' }}
                                {{ $report->type == 'other' ? 'bg-gray-100 text-gray-600' : '' }}">
                                {{ $report->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-[10px] font-black px-2 py-0.5 rounded-full uppercase
                                {{ $report->priority == 'critical' ? 'bg-red-600 text-white shadow-sm' : '' }}
                                {{ $report->priority == 'high' ? 'bg-orange-100 text-orange-600 border border-orange-200' : '' }}
                                {{ $report->priority == 'medium' ? 'bg-blue-100 text-blue-600 border border-blue-200' : '' }}
                                {{ $report->priority == 'low' ? 'bg-slate-100 text-slate-600 border border-slate-200' : '' }}">
                                {{ $report->priority }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-700">{{ $report->user->name }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full uppercase 
                                {{ $report->status == 'resolved' ? 'bg-green-100 text-green-600' : 'bg-amber-100 text-amber-600' }}">
                                {{ $report->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('reports.pdf', $report) }}" class="bg-slate-700 hover:bg-slate-800 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition shadow-sm flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        PDF
                                    </a>

                                    @if($report->latitude && $report->longitude)
                                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $report->latitude }},{{ $report->longitude }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition shadow-sm flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            Navigate
                                        </a>
                                    @endif

                                    @if($report->status !== 'resolved')
                                        <form action="{{ route('admin.reports.assign-responder', $report) }}" method="POST" class="flex items-center gap-1 border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                                            @csrf
                                            <select name="responder_id" class="text-xs border-none bg-gray-50 focus:ring-0 py-1.5 pl-2 pr-6 h-full" required>
                                                <option value="">Assign Responder</option>
                                                @foreach($responders as $responder)
                                                    <option value="{{ $responder->id }}" {{ $report->responder_id == $responder->id ? 'selected' : '' }}>
                                                        {{ $responder->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1.5 text-xs font-bold transition h-full border-l border-indigo-600">
                                                Assign
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.reports.resolve', $report) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition shadow-sm">
                                                Resolve
                                            </button>
                                        </form>
                                    @endif
                                
                                <form action="{{ route('admin.reports.delete', $report) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this report?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition shadow-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $reports->links() }}
    </div>
</div>
@endsection
