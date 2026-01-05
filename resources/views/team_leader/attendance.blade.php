@extends('team_leader.layouts.index')

@section('content-student')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/student-dashboard">Home</a></li>
        <li class="breadcrumb-item"><a href="/attendances">Attendances</a></li>
        <li class="breadcrumb-item active">Attendance Records</li>
      </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    {{-- <div class="row">
        <div class="col-lg-12">     
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Attendance Records</h5>
               
                <!-- Table with stripped rows -->
                <table id="myTableMembers" class="table">
                  <thead>
                    <tr>
                      <th><b>N</b>ame</th>
                      <th>Grade Level</th> 
                      <th>Gender</th>
                      <th>Total Fines (Pesos)</th>
                      <th>Records</th>
                    </tr>
                  </thead> 
                  <tbody>
                    @foreach($teamMembers as $member)   
                    <tr>
                      <td> {{ $member->student->name }} </td>
                      <td>{{ $member->student->grade_level }}</td>
                      <td>{{ $member->student->gender }}</td>
                      <td>₱ {{ number_format($member->overallFines, 2) }}</td>
                      <td>
                        <a href="{{ url('/attendance/' . $member->id) }}" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="View Attendance Record"><i class="ri-eye-fill"></i></a>
                      </td>
                     </tr>
                     @endforeach
                  </tbody>
                </table>
                <!-- End Table with stripped rows -->

              </div>
            </div>

          </div>
    </div> --}}

    <div class="row">
    <div class="col-lg-12">     
        <div class="card attendance-records-card">
            <div class="card-header bg-light">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-clipboard-data text-primary me-2"></i>
                            Attendance Records
                        </h5>
                        <p class="text-muted mb-0 small">Track and manage team member attendance</p>
                    </div>
                    
                </div>
            </div>

            <div class="card-body">
                <!-- Stats Summary -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-primary">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="stat-content">
                                <h6 class="stat-number">{{ count($teamMembers) }}</h6>
                                <span class="stat-label">Total Members</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-warning">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                            <div class="stat-content">
                                <h6 class="stat-number">₱{{ number_format($teamMembers->sum('overallFines'), 2) }}</h6>
                                <span class="stat-label">Total Fines</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-danger">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <div class="stat-content">
                                <h6 class="stat-number">{{ $teamMembers->where('overallFines', '>', 0)->count() }}</h6>
                                <span class="stat-label">With Fines</span>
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
                                       placeholder="Search by name, grade level, or gender...">
                               
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="filter-controls d-flex gap-2">
                            <!-- Grade Level Filter -->
                            <select class="form-select form-select-sm" id="gradeFilter">
                                <option value="">All Grades</option>
                                @foreach($teamMembers->pluck('student.grade_level')->unique()->sort() as $grade)
                                    <option value="{{ $grade }}">Grade {{ $grade }}</option>
                                @endforeach
                            </select>
                            
                            <!-- Gender Filter -->
                            <select class="form-select form-select-sm" id="genderFilter">
                                <option value="">All Genders</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                            
                            <!-- Fines Filter -->
                            <select class="form-select form-select-sm" id="finesFilter">
                                <option value="">All Records</option>
                                <option value="with-fines">With Fines</option>
                                <option value="no-fines">No Fines</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="table-responsive">
                    <table id="myTableMembers" class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="sortable" data-sort="name">
                                    <i class="bi bi-person-fill me-1"></i>Name
                                    <i class="bi bi-chevron-expand sort-icon"></i>
                                </th>
                                <th class="sortable" data-sort="grade">
                                    <i class="bi bi-mortarboard-fill me-1"></i>Grade Level
                                    <i class="bi bi-chevron-expand sort-icon"></i>
                                </th>
                                <th class="sortable" data-sort="gender">
                                    <i class="bi bi-gender-ambiguous me-1"></i>Gender
                                    <i class="bi bi-chevron-expand sort-icon"></i>
                                </th>
                                <th class="sortable" data-sort="fines">
                                    <i class="bi bi-currency-peso me-1"></i>Total Fines
                                    <i class="bi bi-chevron-expand sort-icon"></i>
                                </th>
                                <th class="text-center">
                                    <i class="bi bi-gear-fill me-1"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @foreach($teamMembers as $index => $member)   
                            <tr class="member-row fade-in" style="animation-delay: {{ $index * 0.05 }}s"
                                data-name="{{ strtolower($member->student->name) }}"
                                data-grade="{{ $member->student->grade_level }}"
                                data-gender="{{ $member->student->gender }}"
                                data-fines="{{ $member->overallFines }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="member-avatar me-3">
                                            <div class="avatar-circle">
                                                {{ substr($member->student->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div>
                                            <div class="member-name">{{ $member->student->name }}</div>
                                            <small class="text-muted">ID: {{ $member->student->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                   
                                    {{ $member->student->grade_level }}
                                    
                                </td>
                                <td>
                                    <span class="gender-indicator {{ strtolower($member->student->gender) }}">
                                        <i class="bi bi-{{ $member->student->gender == 'Male' ? 'person-fill' : 'person-dress' }} me-1"></i>
                                        {{ $member->student->gender }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fines-display">
                                        @if($member->overallFines > 0)
                                            <span class="badge bg-danger fines-badge">
                                                ₱{{ number_format($member->overallFines, 2) }}
                                            </span>
                                            @if($member->overallFines > 100)
                                                <i class="bi bi-exclamation-triangle-fill text-warning ms-1" 
                                                   data-bs-toggle="tooltip" title="High fines amount"></i>
                                            @endif
                                        @else
                                            <span class="badge bg-success">
                                                ₱0.00
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="action-buttons">
                                        <a href="{{ url('/attendance/' . $member->id) }}" 
                                           class="btn btn-primary btn-sm action-btn" 
                                           data-bs-toggle="tooltip" 
                                           title="View Attendance Record">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <button class="btn btn-outline-info btn-sm action-btn ms-1" 
                                                onclick="showMemberDetails({{ $member->id }}, '{{ $member->student->name }}')"
                                                data-bs-toggle="tooltip" 
                                                title="Quick Details">
                                            <i class="bi bi-info-circle"></i>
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
                    <h5 class="text-muted">No records found</h5>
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
                                Showing <span id="showingCount">{{ count($teamMembers) }}</span> of 
                                <span id="totalCount">{{ count($teamMembers) }}</span> members
                            </small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                Last updated: <span id="lastUpdated">{{ now()->format('M d, Y h:i A') }}</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Card Styling */
.attendance-records-card {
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

.member-name {
    font-weight: 600;
    color: #2c3e50;
}

/* Badges */
.grade-badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
}

.gender-indicator {
    display: flex;
    align-items: center;
    font-weight: 500;
}

.gender-indicator.male {
    color: #007bff;
}

.gender-indicator.female {
    color: #e91e63;
}

.fines-badge {
    font-size: 0.85rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-weight: 600;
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
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    const gradeFilter = document.getElementById('gradeFilter');
    const genderFilter = document.getElementById('genderFilter');
    const finesFilter = document.getElementById('finesFilter');
    const tableBody = document.getElementById('tableBody');
    const noResults = document.getElementById('noResults');
    const showingCount = document.getElementById('showingCount');
    const totalCount = document.getElementById('totalCount');
    
    let currentSort = { column: null, direction: 'asc' };
    
    // Search and Filter Function
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const gradeValue = gradeFilter.value;
        const genderValue = genderFilter.value;
        const finesValue = finesFilter.value;
        
        const rows = tableBody.querySelectorAll('.member-row');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const name = row.dataset.name;
            const grade = row.dataset.grade;
            const gender = row.dataset.gender;
            const fines = parseFloat(row.dataset.fines);
            
            let show = true;
            
            // Search filter
            if (searchTerm && !name.includes(searchTerm) && 
                !grade.includes(searchTerm) && 
                !gender.toLowerCase().includes(searchTerm)) {
                show = false;
            }
            
            // Grade filter
            if (gradeValue && grade !== gradeValue) {
                show = false;
            }
            
            // Gender filter
            if (genderValue && gender !== genderValue) {
                show = false;
            }
            
            // Fines filter
            if (finesValue === 'with-fines' && fines === 0) {
                show = false;
            } else if (finesValue === 'no-fines' && fines > 0) {
                show = false;
            }
            
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });
        
        // Update counts
        showingCount.textContent = visibleCount;
        
        // Show/hide no results
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        tableBody.parentElement.style.display = visibleCount === 0 ? 'none' : '';
    }
    
    // Sort Function
    function sortTable(column) {
        const rows = Array.from(tableBody.querySelectorAll('.member-row'));
        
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
                case 'grade':
                    aVal = parseInt(a.dataset.grade);
                    bVal = parseInt(b.dataset.grade);
                    break;
                case 'gender':
                    aVal = a.dataset.gender;
                    bVal = b.dataset.gender;
                    break;
                case 'fines':
                    aVal = parseFloat(a.dataset.fines);
                    bVal = parseFloat(b.dataset.fines);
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
    searchInput.addEventListener('input', filterTable);
    gradeFilter.addEventListener('change', filterTable);
    genderFilter.addEventListener('change', filterTable);
    finesFilter.addEventListener('change', filterTable);
    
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
    document.getElementById('gradeFilter').value = '';
    document.getElementById('genderFilter').value = '';
    document.getElementById('finesFilter').value = '';
    
    // Trigger filter
    document.getElementById('searchInput').dispatchEvent(new Event('input'));
}



function showMemberDetails(memberId, memberName) {
    // You can implement a modal or redirect to details page
    Swal.fire({
        title: memberName,
        html: `
            <div class="text-start">
                <p><strong>Member ID:</strong> ${memberId}</p>
                <p><strong>Quick Actions:</strong></p>
                <div class="d-grid gap-2">
                    <a href="/attendance/${memberId}" class="btn btn-primary">
                        <i class="bi bi-eye me-2"></i>View Full Record
                    </a>
                </div>
            </div>
        `,
        showConfirmButton: false,
        showCloseButton: true,
        customClass: {
            popup: 'member-details-modal'
        }
    });
}
</script>
  </section>


<!-- Script to initialize DataTable -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
      const myTable = document.querySelector("#myTableMembers");
      const dataTable = new simpleDatatables.DataTable(myTable);
  });
</script>


@endsection