@extends('layouts.app')

@section('title', 'Templates Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                Your Templates
                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                    New
                </span>
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Create and manage invitation templates.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
            <button onclick="toggleFilter()"
                    class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                <i class="fas fa-filter mr-2"></i>
                Filter
            </button>
            <button onclick="openCreateModal()" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                Create Template
            </button>
        </div>
    </div>

    <!-- Filters and Search -->
    <div id="filter-bar" class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-4 hidden">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search Templates</label>
                <input type="text" id="search" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700" placeholder="Search...">
            </div>
            <div>
                <label for="type-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                <select id="type-filter" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700">
                    <option value="">All Types</option>
                    <option value="email">Email</option>
                    <option value="whatsapp">WhatsApp</option>
                    <option value="sms">SMS</option>
                    <option value="print">Print</option>
                </select>
            </div>
            <div>
                <label for="status-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <select id="status-filter" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Modern DataTable -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table id="templates-table" class="w-full">
                <thead>
                    <tr>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Name</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Type</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create/Edit Template Modal -->
@include('templates.partials.template-modal')

@push('scripts')
<!-- DataTables CSS and JS -->
<style>
    #templates-table_wrapper { padding: 1.5rem; }
    #templates-table_filter { display: none; }

    /* Table styles */
    #templates-table {
        border-collapse: collapse;
        width: 100%;
    }
    #templates-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
    }
    .dark #templates-table thead {
        background: linear-gradient(135deg, rgba(55, 65, 81, 0.8) 0%, rgba(31, 41, 55, 0.9) 100%);
        border-bottom: 2px solid #4b5563;
    }
    #templates-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #374151;
        position: relative;
    }
    .dark #templates-table th {
        color: #f3f4f6;
    }
    #templates-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease-in-out;
    }
    .dark #templates-table tbody tr {
        border-bottom: 1px solid #374151;
    }
    #templates-table tbody tr:last-child {
        border-bottom-width: 0;
    }
    #templates-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark #templates-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(55, 65, 81, 0.4) 0%, rgba(31, 41, 55, 0.5) 100%);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
    }
    #templates-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        color: #1f2937;
    }
    .dark #templates-table td {
        color: #f9fafb;
    }

    /* Modern Length Dropdown */
    #templates-table_length {
        margin-bottom: 1.5rem;
    }
    #templates-table_length label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        color: #374151;
    }
    .dark #templates-table_length label {
        color: #d1d5db;
    }
    #templates-table_length select {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }
    .dark #templates-table_length select {
        background: #374151;
        border-color: #4b5563;
        color: #f9fafb;
    }
    #templates-table_length select:hover {
        border-color: #d1d5db;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark #templates-table_length select:hover {
        border-color: #6b7280;
    }
    #templates-table_length select:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }
    .dark #templates-table_length select:focus {
        border-color: #a78bfa;
        box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.2);
    }

    /* Modern Pagination */
    #templates-table_info {
        font-weight: 500;
        color: #6b7280;
        margin-top: 1.5rem;
    }
    .dark #templates-table_info {
        color: #9ca3af;
    }
    #templates-table_paginate {
        margin-top: 1.5rem;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
    }
    .dataTables_paginate .paginate_button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.5rem;
        height: 2.5rem;
        padding: 0 0.75rem;
        margin: 0 0.125rem;
        border-radius: 0.75rem;
        border: 2px solid transparent;
        background: white;
        color: #374151;
        font-weight: 500;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        cursor: pointer;
    }
    .dark .dataTables_paginate .paginate_button {
        background: #374151;
        color: #f9fafb;
        border-color: #4b5563;
    }
    .dataTables_paginate .paginate_button:hover {
        background: #f8fafc;
        border-color: #d1d5db;
        color: #1f2937;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark .dataTables_paginate .paginate_button:hover {
        background: #4b5563;
        border-color: #6b7280;
        color: #f9fafb;
    }
    .dataTables_paginate .paginate_button.current,
    .dark .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white !important;
        border-color: #8b5cf6;
        box-shadow: 0 4px 6px -1px rgba(139, 92, 246, 0.3), 0 2px 4px -1px rgba(139, 92, 246, 0.2);
        transform: translateY(-1px);
    }
    .dataTables_paginate .paginate_button.current:hover {
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        border-color: #7c3aed;
    }
    .dataTables_paginate .paginate_button.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    .dataTables_paginate .paginate_button.disabled:hover {
        background: white;
        border-color: transparent;
        transform: none;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }
    .dark .dataTables_paginate .paginate_button.disabled:hover {
        background: #374151;
        border-color: #4b5563;
    }
</style>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.tailwindcss.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.tailwindcss.min.js"></script>

<script>
let templatesTable;

document.addEventListener('DOMContentLoaded', function() {
    initializeDataTable();

    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            templatesTable.search(this.value).draw();
        }, 500);
    });

    $('#type-filter, #status-filter').on('change', function() {
        templatesTable.ajax.reload();
    });
});

function initializeDataTable() {
    templatesTable = $('#templates-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("templates.index") }}',
            type: 'GET',
            data: function(d) {
                d.type = $('#type-filter').val();
                d.status = $('#status-filter').val();
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        },
        columns: [
            { data: 'name', name: 'name' },
            { data: 'type', name: 'type' },
            { data: 'status', name: 'status', render: function(data) {
                const statusConfig = {
                    'draft': 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                    'active': 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
                    'inactive': 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300'
                };
                return `<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md ${statusConfig[data] || 'bg-gray-100'}">${data}</span>`;
            }},
            { data: 'id', name: 'id', orderable: false, searchable: false, render: function(data) {
                return `<div class="flex items-center space-x-2">
                            <button onclick="openEditModal(${data})" class="inline-flex items-center p-2 text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-all duration-200" title="Edit Template">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button onclick="deleteTemplate(${data})" class="inline-flex items-center p-2 text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-all duration-200" title="Delete Template">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>`;
            }}
        ],
        pagingType: 'full_numbers',
        language: {
            lengthMenu: "Show _MENU_",
            info: "Showing _START_ to _END_ of _TOTAL_ templates",
            infoEmpty: "No templates found",
            infoFiltered: "(filtered from _MAX_ total)",
            paginate: { first: "«", last: "»", next: "→", previous: "←" }
        },
        drawCallback: function(settings) {
            $('#templates-table_length label').contents().filter(function() {
                return this.nodeType === 3;
            }).remove();
        }
    });
}

function deleteTemplate(id) {
    if (confirm('Are you sure you want to delete this template? This action cannot be undone.')) {
        fetch(`/templates/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                templatesTable.ajax.reload();
            } else {
                showToast(data.errors?.message || 'Error deleting template', 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting template:', error);
            showToast('Error deleting template', 'error');
        });
    }
}

function openCreateModal() {
    document.getElementById('modal-title').textContent = 'Create New Template';
    const form = document.getElementById('template-form');
    form.reset();
    form.action = '{{ route("templates.store") }}';
    
    // Remove _method input if it exists from a previous edit session
    const methodInput = form.querySelector('input[name="_method"]');
    if (methodInput) {
        methodInput.remove();
    }
    
    document.getElementById('modal-submit-btn').textContent = 'Create Template';
    
    document.getElementById('template-modal').classList.remove('hidden');
}

function openEditModal(id) {
    fetch(`/templates/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const template = data.template;
                const form = document.getElementById('template-form');

                document.getElementById('modal-title').textContent = 'Edit Template';
                form.action = `/templates/${template.id}`;
                if (!form.querySelector('input[name="_method"]')) {
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'PUT';
                    form.appendChild(methodInput);
                }
                
                document.getElementById('modal-submit-btn').textContent = 'Update Template';
                
                // Populate form fields
                document.getElementById('name').value = template.name;
                document.getElementById('type').value = template.type;
                document.getElementById('subject').value = template.subject;
                document.getElementById('content').value = template.content;
                document.getElementById('status').value = template.status;

                document.getElementById('template-modal').classList.remove('hidden');
            } else {
                showToast('Error loading template details', 'error');
            }
        })
        .catch(error => {
            console.error('Error loading template:', error);
            showToast('Error loading template details', 'error');
        });
}

function toggleFilter() {
    $('#filter-bar').toggleClass('hidden');
}
</script>
@endpush
@endsection 