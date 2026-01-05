@extends('layouts.index')

@section('content')

<div class="pagetitle">
    <h1>Grievance-Committee Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item active">Messages</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
<div class="row">
    <div class="col-lg-12">
        <div class="card feedback-table-card">
            @session('success')
                <script>
                    const Toast = Swal.mixin({
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 4000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.onmouseenter = Swal.stopTimer;
                            toast.onmouseleave = Swal.resumeTimer;
                        }
                    });
                    Toast.fire({
                        icon: "success",
                        title: "Feedback Created successfully"
                    });
                </script>
            @endsession 

            @session('success-edit')
                <script>
                    const Toast = Swal.mixin({
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 4000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.onmouseenter = Swal.stopTimer;
                            toast.onmouseleave = Swal.resumeTimer;
                        }
                    });
                    Toast.fire({
                        icon: "success",
                        title: "Feedback Read successfully"
                    });
                </script>
            @endsession

            <!-- Card Header -->
            <div class="card-header bg-light">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-chat-dots text-primary me-2"></i>
                            Feedback Management
                        </h5>
                        <p class="text-muted mb-0 small">Manage and respond to user feedback</p>
                    </div>
                    
                </div>
            </div>

            <div class="card-body">
                <!-- Statistics Summary -->
                <div class="row mb-4">
                    @php
                        $totalFeedback = $feedbacks->total(); // Use total() for paginated data
                        $currentPageCount = $feedbacks->count(); // Current page count
                        $readFeedback = $feedbacks->where('status', '1')->count();
                        $unreadFeedback = $feedbacks->where('status', '0')->count();
                        $readPercentage = $totalFeedback > 0 ? ($readFeedback / $totalFeedback) * 100 : 0;
                    @endphp
                    
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-primary">
                                <i class="bi bi-chat-dots-fill"></i>
                            </div>
                            <div class="stat-content">
                                <h6 class="stat-number">{{ $totalFeedback }}</h6>
                                <span class="stat-label">Total Feedback</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-success">
                                <i class="bi bi-envelope-open-fill"></i>
                            </div>
                            <div class="stat-content">
                                <h6 class="stat-number">{{ $readFeedback }}</h6>
                                <span class="stat-label">Read</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-warning">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="stat-content">
                                <h6 class="stat-number">{{ $unreadFeedback }}</h6>
                                <span class="stat-label">Unread</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-info">
                                <i class="bi bi-percent"></i>
                            </div>
                            <div class="stat-content">
                                <h6 class="stat-number">{{ number_format($readPercentage, 1) }}%</h6>
                                <span class="stat-label">Response Rate</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search and Filter Controls -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="search-container">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" 
                                       placeholder="Search by name, email, or subject...">
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="filter-controls d-flex gap-2">
                            <!-- Status Filter -->
                            <select class="form-select form-select-sm" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="read">Read Only</option>
                                <option value="unread">Unread Only</option>
                            </select>
                            
                            <!-- Quick Filter Buttons -->
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="filterByStatus('read')">
                                    <i class="bi bi-envelope-open me-1"></i>Read
                                </button>
                                <button type="button" class="btn btn-outline-warning btn-sm" onclick="filterByStatus('unread')">
                                    <i class="bi bi-envelope me-1"></i>Unread
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="filterByStatus('all')">
                                    <i class="bi bi-list me-1"></i>All
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="table-responsive">
                    <table id="myTableFeed" class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="sortable" data-sort="name">
                                    <i class="bi bi-person-fill me-1"></i>Team Leader
                                    <i class="bi bi-chevron-expand sort-icon"></i>
                                </th>
                                <th class="sortable" data-sort="email">
                                    <i class="bi bi-envelope-fill me-1"></i>Email
                                    <i class="bi bi-chevron-expand sort-icon"></i>
                                </th>
                                <th class="sortable" data-sort="subject">
                                    <i class="bi bi-bookmark-fill me-1"></i>Subject
                                    <i class="bi bi-chevron-expand sort-icon"></i>
                                </th>
                                <th class="sortable" data-sort="status">
                                    <i class="bi bi-flag-fill me-1"></i>Status
                                    <i class="bi bi-chevron-expand sort-icon"></i>
                                </th>
                                <th class="text-center">
                                    <i class="bi bi-gear-fill me-1"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @foreach ($feedbacks as $index => $feedback)
                                <tr class="feedback-row fade-in" 
                                    style="animation-delay: {{ $index * 0.05 }}s"
                                    data-name="{{ strtolower($feedback->name) }}"
                                    data-email="{{ strtolower($feedback->email) }}"
                                    data-subject="{{ strtolower($feedback->subject) }}"
                                    data-status="{{ $feedback->status == '1' ? 'read' : 'unread' }}">
                                    
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="member-avatar me-3">
                                                <div class="avatar-circle {{ $feedback->status == '0' ? 'unread-avatar' : '' }}">
                                                    {{ substr($feedback->name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="member-name {{ $feedback->status == '0' ? 'fw-bold' : '' }}">
                                                    {{ $feedback->name }}
                                                </div>
                                                <small class="text-muted">Team Leader</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="email-display">
                                            <i class="bi bi-envelope me-2 text-muted"></i>
                                            <span class="{{ $feedback->status == '0' ? 'fw-bold' : '' }}">
                                                {{ $feedback->email }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="subject-display">
                                            <div class="subject-text {{ $feedback->status == '0' ? 'fw-bold' : '' }}">
                                                {{ Str::limit($feedback->subject, 40) }}
                                            </div>
                                            @if(strlen($feedback->subject) > 40)
                                                <small class="text-muted" data-bs-toggle="tooltip" title="{{ $feedback->subject }}">
                                                    Click to view full subject
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="status-display">
                                            @if($feedback->status == "1")
                                                <span class="badge bg-success status-badge">
                                                    <i class="bi bi-envelope-open me-1"></i>Read
                                                </span>
                                            @else
                                                <span class="badge bg-warning status-badge pulse-badge">
                                                    <i class="bi bi-envelope me-1"></i>Unread
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="action-buttons">
                                            <a href="{{ route('grievanceMessage.show', $feedback->id) }}" 
                                               class="btn btn-primary btn-sm action-btn" 
                                               data-bs-toggle="tooltip" 
                                               title="View Feedback">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                            
                                            <button class="btn btn-outline-danger btn-sm action-btn ms-1" 
                                                    onclick="deleteAlert(event, {{ $feedback->id }})" 
                                                    data-bs-toggle="tooltip" 
                                                    title="Delete Feedback">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- No Results Message -->
                <div id="noResults" class="text-center py-5" style="display: none;">
                    <div class="no-results-icon mb-3">
                        <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="text-muted">No feedback found</h5>
                    <p class="text-muted">Try adjusting your search or filter criteria</p>
                    <button class="btn btn-outline-primary btn-sm" onclick="clearAllFilters()">
                        <i class="bi bi-arrow-clockwise me-1"></i>Clear All Filters
                    </button>
                </div>

                <!-- Table Footer -->
                <div class="table-footer mt-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                Showing {{ $feedbacks->firstItem() ?? 0 }} to {{ $feedbacks->lastItem() ?? 0 }} of 
                                <span id="totalCount">{{ $feedbacks->total() }}</span> feedback entries
                            </small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                Last updated: <span id="lastUpdated">{{ now()->format('M d, Y h:i A') }}</span>
                            </small>
                        </div>
                    </div>
                </div>
            
                <!-- Pagination Section -->
                @if($feedbacks->hasPages())
                    <div class="pagination-section mt-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="pagination-info">
                                    <span class="text-muted">
                                        Page {{ $feedbacks->currentPage() }} of {{ $feedbacks->lastPage() }}
                                        ({{ $feedbacks->total() }} total entries)
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-end">
                                    {{ $feedbacks->appends(request()->query())->links('custom-pagination') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
/* Card Styling */
.feedback-table-card {
    border: none;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    padding: 1.5rem;
}

/* Stats Cards */
.stat-card {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: #fff;
    border-radius: 10px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    margin-right: 1rem;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    line-height: 1;
}

.stat-label {
    font-size: 0.8rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Search and Filter Controls */
.search-container .input-group-text {
    background: #f8f9fa;
    border-color: #dee2e6;
}

.search-container .form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}

.filter-controls .form-select {
    min-width: 120px;
}

/* Table Styling */
.table {
    margin-bottom: 0;
}

.table thead th {
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
    padding: 1rem 0.75rem;
    vertical-align: middle;
}

.table tbody td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f3f4;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Member Avatar */
.member-avatar .avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1.1rem;
}

.member-avatar .unread-avatar {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    animation: pulse 2s infinite;
}

.member-name {
    color: #2c3e50;
}

/* Email Display */
.email-display {
    display: flex;
    align-items: center;
}

/* Subject Display */
.subject-display .subject-text {
    color: #2c3e50;
    line-height: 1.4;
}

/* Status Badges */
.status-badge {
    font-size: 0.85rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-weight: 600;
}

.pulse-badge {
    animation: pulse 2s infinite;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    justify-content: center;
    align-items: center;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    transition: all 0.2s ease;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

/* Sortable Headers */
.sortable {
    cursor: pointer;
    user-select: none;
    position: relative;
    transition: all 0.2s ease;
}

.sortable:hover {
    background-color: #e9ecef;
    color: #0d6efd;
}

.sort-icon {
    font-size: 0.8rem;
    opacity: 0.5;
    transition: all 0.2s ease;
}

.sortable:hover .sort-icon {
    opacity: 1;
}

.sortable.asc .sort-icon::before {
    content: "\F282"; /* bi-chevron-up */
}

.sortable.desc .sort-icon::before {
    content: "\F286"; /* bi-chevron-down */
}

/* Animations */
.fade-in {
    animation: fadeInUp 0.5s ease forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* No Results */
.no-results-icon {
    opacity: 0.5;
}

/* Table Footer */
.table-footer {
    padding-top: 1rem;
    border-top: 1px solid #e9ecef;
}

/* Responsive */
@media (max-width: 768px) {
    .stat-card {
        margin-bottom: 1rem;
    }

    .filter-controls {
        flex-direction: column;
        gap: 0.5rem !important;
    }

    .filter-controls .form-select {
        min-width: auto;
    }

    .action-buttons {
        flex-direction: column;
        gap: 0.25rem;
    }

    .table-responsive {
        font-size: 0.9rem;
    }
}

/* Pagination Styling */
.pagination-section {
    border-top: 1px solid #e9ecef;
    padding-top: 1.5rem;
}

.pagination-info {
    display: flex;
    align-items: center;
}

.pagination {
    margin: 0;
}

.page-link {
    border: 1px solid #dee2e6;
    color: #6c757d;
    padding: 0.5rem 0.75rem;
    margin: 0 2px;
    border-radius: 6px;
    transition: all 0.2s ease;
    text-decoration: none;
}

.page-link:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
    color: #495057;
    transform: translateY(-1px);
}

.page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
    font-weight: 600;
}

.page-item.disabled .page-link {
    color: #adb5bd;
    background-color: #fff;
    border-color: #dee2e6;
    cursor: not-allowed;
}

.page-link:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Pagination Responsive */
@media (max-width: 768px) {
    .pagination-section .row {
        flex-direction: column-reverse;
        gap: 1rem;
    }
    
    .pagination-section .col-md-6 {
        text-align: center;
    }
    
    .pagination {
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .page-link {
        padding: 0.4rem 0.6rem;
        font-size: 0.9rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('tableBody');
    const noResults = document.getElementById('noResults');
    const showingCount = document.getElementById('showingCount');
    const totalCount = document.getElementById('totalCount');

    let currentSort = { column: null, direction: 'asc' };

    // Search and Filter Function
    // Update the filter function to work with pagination
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        
        // For paginated data, we need to redirect with query parameters
        const url = new URL(window.location);
        
        if (searchTerm) {
            url.searchParams.set('search', searchTerm);
        } else {
            url.searchParams.delete('search');
        }
        
        if (statusValue) {
            url.searchParams.set('status', statusValue);
        } else {
            url.searchParams.delete('status');
        }
        
        // Reset to page 1 when filtering
        url.searchParams.delete('page');
        
        // Redirect with new parameters
        window.location.href = url.toString();
    }

    // Sort Function
    function sortTable(column) {
        const rows = Array.from(tableBody.querySelectorAll('.feedback-row'));
        
        // Update sort direction
        if (currentSort.column === column) {
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort.column = column;
            currentSort.direction = 'asc';
        }
        
        // Update sort indicators
        document.querySelectorAll('.sortable').forEach(th => {
            th.classList.remove('asc', 'desc');
        });
        document.querySelector(`[data-sort="${column}"]`).classList.add(currentSort.direction);
        
        // Sort rows
        rows.sort((a, b) => {
            let aVal, bVal;
            
            switch (column) {
                case 'name':
                    aVal = a.dataset.name;
                    bVal = b.dataset.name;
                    break;
                case 'email':
                    aVal = a.dataset.email;
                    bVal = b.dataset.email;
                    break;
                case 'subject':
                    aVal = a.dataset.subject;
                    bVal = b.dataset.subject;
                    break;
                case 'status':
                    aVal = a.dataset.status;
                    bVal = b.dataset.status;
                    break;
            }
            
            if (currentSort.direction === 'asc') {
                return aVal > bVal ? 1 : -1;
            } else {
                return aVal < bVal ? 1 : -1;
            }
        });
        
        // Reorder DOM
        rows.forEach(row => tableBody.appendChild(row));
    }

    // Event Listeners
    // Update search input to use debounced search
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            filterTable();
        }, 500); // 500ms delay
    });
    statusFilter.addEventListener('change', filterTable);

    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        filterTable();
    });

    // Sort event listeners
    document.querySelectorAll('.sortable').forEach(th => {
        th.addEventListener('click', function() {
            sortTable(this.dataset.sort);
        });
    });

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Global Functions
function clearAllFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    
    // Trigger filter
    document.getElementById('searchInput').dispatchEvent(new Event('input'));
}


function filterByStatus(status) {
    const statusFilter = document.getElementById('statusFilter');
    
    switch (status) {
        case 'read':
            statusFilter.value = 'read';
            break;
        case 'unread':
            statusFilter.value = 'unread';
            break;
        default:
            statusFilter.value = '';
    }
    
    statusFilter.dispatchEvent(new Event('change'));
}



function deleteAlert(event, feedbackId) {
    event.preventDefault();
    
    Swal.fire({
        title: "Are you sure to Delete this feedback?",
        text: "You will not be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i>Yes, Delete',
        cancelButtonText: '<i class="bi bi-x-circle me-1"></i>Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: "Deleted!",
                text: "Feedback has been deleted.",
                icon: "success"
            });
            // Add your delete logic here
            window.location.href = `feedback_delete/${feedbackId}`;
        }
    });
}
</script>

  </section>

@endsection