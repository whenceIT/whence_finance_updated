@extends('layouts.master')

@section('title')
Whence Performance Awards
@endsection

<style>
    .category-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 25px;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border-color: #007bff;
    }

    .category-card.active {
        border-color: #28a745;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    }

    .category-icon {
        font-size: 48px;
        margin-bottom: 15px;
        display: block;
    }

    .category-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }

    .category-description {
        font-size: 0.875rem;
        color: #666;
        flex-grow: 1;
    }

    .category-badge {
        margin-top: 15px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-branch { background: #e3f2fd; color: #1565c0; }
    .-badge-manager { background: #f3e5f5; color: #7b1fa2; }
    .badge-officer { background: #fff3e0; color: #e65100; }
    .badge-recovery { background: #e8f5e9; color: #2e7d32; }

    .results-container {
        display: none;
        margin-top: 30px;
        animation: fadeIn 0.3s ease;
    }

    .results-container.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .results-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e0e0e0;
    }

    .results-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
    }

    .date-filters {
        display: flex;
        gap: 15px;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-group label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-group input {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.875rem;
    }

    .btn-refresh {
        padding: 8px 20px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-refresh:hover {
        background: #0056b3;
    }

    .btn-refresh:disabled {
        background: #6c757d;
        cursor: not-allowed;
    }

    .btn-back {
        padding: 8px 20px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        margin-right: 15px;
    }

    .btn-back:hover {
        background: #5a6268;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .data-table th {
        background: #f8f9fa;
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #dee2e6;
        white-space: nowrap;
    }

    .data-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .data-table tbody tr:hover {
        background: #f8f9fa;
    }

    .data-table .rank {
        font-weight: 700;
        color: #007bff;
        width: 60px;
    }

    .data-table .rank-1 { color: #ffc107; }
    .data-table .rank-2 { color: #9e9e9e; }
    .data-table .rank-3 { color: #cd7f32; }

    .data-table .amount {
        font-weight: 600;
        color: #2e7d32;
        text-align: right;
    }

    .data-table .count {
        text-align: center;
        color: #666;
    }

    .loading-overlay {
        display: none;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.9);
        justify-content: center;
        align-items: center;
        z-index: 10;
        border-radius: 8px;
    }

    .loading-overlay.active {
        display: flex;
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #007bff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .table-wrapper {
        position: relative;
        overflow-x: auto;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #e0e0e0;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin: 0;
    }

    .page-subtitle {
        color: #666;
        font-size: 1rem;
        margin-top: 5px;
    }
</style>

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div>
            <h1 class="page-title">Whence Performance Awards</h1>
            <p class="page-subtitle">Select a category to view top performers based on repayment collections</p>
        </div>
        <a href="{{ url()->previous() }}" target="_self" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Category Selection Cards -->
    <div id="category-selection" class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="category-card" data-category="branch" onclick="selectCategory('branch')">
                <span class="category-icon"><i class="fa fa-building text-primary"></i></span>
                <h3 class="category-title">Best Performing Branch</h3>
                <p class="category-description">Branches ranked by total repayment collections (full, part, and reloan payments)</p>
                <span class="category-badge badge-branch">View Branches</span>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="category-card" data-category="manager" onclick="selectCategory('manager')">
                <span class="category-icon"><i class="fa fa-user-tie text-purple"></i></span>
                <h3 class="category-title">Best Performing Manager</h3>
                <p class="category-description">Branch managers (role_id=4) ranked by their branch's repayment collections</p>
                <span class="category-badge badge-manager">View Managers</span>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="category-card" data-category="loan_officer" onclick="selectCategory('loan_officer')">
                <span class="category-icon"><i class="fa fa-user-check text-warning"></i></span>
                <h3 class="category-title">Best Performing Loan Officer</h3>
                <p class="category-description">Loan officers ranked by their personal repayment collections</p>
                <span class="category-badge badge-officer">View Officers</span>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="category-card" data-category="recovery_rep" onclick="selectCategory('recovery_rep')">
                <span class="category-icon"><i class="fa fa-shield-alt text-success"></i></span>
                <h3 class="category-title">Best Performing Recoveries Rep</h3>
                <p class="category-description">Recovery specialists ranked by their repayment collections</p>
                <span class="category-badge badge-recovery">View Specialists</span>
            </div>
        </div>
    </div>

    <!-- Results Container -->
    <div id="results-container" class="results-container">
        <div class="results-header">
            <div>
                <button class="btn-back" onclick="showCategories()"><i class="fa fa-arrow-left"></i> Back to Categories</button>
                <h2 id="results-title" class="results-title d-inline-block ms-2"></h2>
            </div>
            <div class="date-filters">
                <div class="filter-group">
                    <label>From Date</label>
                    <input type="date" id="date_from" class="form-control">
                </div>
                <div class="filter-group">
                    <label>To Date</label>
                    <input type="date" id="date_to" class="form-control">
                </div>
                <button class="btn-refresh" id="refresh-btn" onclick="loadCurrentCategory()">
                    <i class="fa fa-sync"></i> Refresh
                </button>
            </div>
        </div>

        <div class="table-wrapper">
            <div class="loading-overlay" id="loading-overlay">
                <div class="spinner"></div>
            </div>
            <table class="data-table" id="data-table">
                <thead>
                    <tr id="table-headers"></tr>
                </thead>
                <tbody id="table-body"></tbody>
            </table>
            <div class="empty-state" id="empty-state" style="display: none;">
                <i class="fa fa-inbox fa-3x mb-3"></i>
                <p>No data available for the selected period</p>
            </div>
        </div>
    </div>
</div>

<script>
    let currentCategory = null;
    const apiEndpoints = {
        'branch': '{{ route("whence_performance_awards.branch") }}',
        'manager': '{{ route("whence_performance_awards.manager") }}',
        'loan_officer': '{{ route("whence_performance_awards.loan_officer") }}',
        'recovery_rep': '{{ route("whence_performance_awards.recovery_rep") }}'
    };

    const categoryTitles = {
        'branch': 'Best Performing Branch',
        'manager': 'Best Performing Manager',
        'loan_officer': 'Best Performing Loan Officer',
        'recovery_rep': 'Best Performing Recoveries Representative'
    };

    const tableColumns = {
        'branch': ['Rank', 'Branch', 'Total Credit', 'Transactions'],
        'manager': ['Rank', 'Branch', 'Manager', 'Total Credit', 'Transactions'],
        'loan_officer': ['Rank', 'Loan Officer', 'Branch', 'Total Credit', 'Transactions'],
        'recovery_rep': ['Rank', 'Recoveries Representative', 'Branch', 'Total Credit', 'Transactions']
    };

    function selectCategory(category) {
        currentCategory = category;
        document.getElementById('category-selection').style.display = 'none';
        document.getElementById('results-container').classList.add('active');
        document.getElementById('results-title').textContent = categoryTitles[category];
        
        // Update active card
        document.querySelectorAll('.category-card').forEach(card => {
            card.classList.remove('active');
            if (card.dataset.category === category) {
                card.classList.add('active');
            }
        });

        // Set default date range to current month
        const now = new Date();
        const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
        const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
        
        document.getElementById('date_from').value = firstDay.toISOString().split('T')[0];
        document.getElementById('date_to').value = lastDay.toISOString().split('T')[0];

        loadCurrentCategory();
    }

    function showCategories() {
        document.getElementById('category-selection').style.display = 'flex';
        document.getElementById('results-container').classList.remove('active');
        currentCategory = null;
        
        document.querySelectorAll('.category-card').forEach(card => {
            card.classList.remove('active');
        });
    }

    function loadCurrentCategory() {
        if (!currentCategory) return;

        const dateFrom = document.getElementById('date_from').value;
        const dateTo = document.getElementById('date_to').value;
        
        const url = new URL(apiEndpoints[currentCategory]);
        if (dateFrom) url.searchParams.append('date_from', dateFrom);
        if (dateTo) url.searchParams.append('date_to', dateTo);

        showLoading(true);
        document.getElementById('empty-state').style.display = 'none';

        fetch(url)
            .then(response => response.json())
            .then(data => {
                renderTable(data);
                showLoading(false);
            })
            .catch(error => {
                console.error('Error loading data:', error);
                showLoading(false);
                document.getElementById('empty-state').style.display = 'block';
                document.getElementById('empty-state').innerHTML = '<i class="fa fa-exclamation-triangle fa-3x mb-3 text-danger"></i><p>Error loading data. Please try again.</p>';
            });
    }

    function renderTable(data) {
        const headers = tableColumns[currentCategory] || data.columns;
        const tableHead = document.getElementById('table-headers');
        const tableBody = document.getElementById('table-body');

        // Render headers
        tableHead.innerHTML = headers.map(h => `<th>${h}</th>`).join('');

        // Render rows
        if (data.data && data.data.length > 0) {
            tableBody.innerHTML = data.data.map((row, index) => {
                const rank = index + 1;
                const rankClass = rank <= 3 ? `rank-${rank}` : '';
                
                let cells = `<td class="rank ${rankClass}">${rank}</td>`;
                
                if (currentCategory === 'branch') {
                    cells += `<td><strong>${row.branch}</strong></td>`;
                    cells += `<td class="amount">${row.total_credit}</td>`;
                    cells += `<td class="count">${row.transaction_count}</td>`;
                } else if (currentCategory === 'manager') {
                    cells += `<td>${row.branch}</td>`;
                    cells += `<td>${row.manager}</td>`;
                    cells += `<td class="amount">${row.total_credit}</td>`;
                    cells += `<td class="count">${row.transaction_count}</td>`;
                } else if (currentCategory === 'loan_officer') {
                    cells += `<td><strong>${row.officer}</strong></td>`;
                    cells += `<td>${row.branch}</td>`;
                    cells += `<td class="amount">${row.total_credit}</td>`;
                    cells += `<td class="count">${row.transaction_count}</td>`;
                } else if (currentCategory === 'recovery_rep') {
                    cells += `<td><strong>${row.specialist}</strong></td>`;
                    cells += `<td>${row.branch}</td>`;
                    cells += `<td class="amount">${row.total_credit}</td>`;
                    cells += `<td class="count">${row.transaction_count}</td>`;
                }
                
                return `<tr>${cells}</tr>`;
            }).join('');
        } else {
            tableBody.innerHTML = '';
            document.getElementById('empty-state').style.display = 'block';
            document.getElementById('empty-state').innerHTML = '<i class="fa fa-inbox fa-3x mb-3"></i><p>No data available for the selected period</p>';
        }
    }

    function showLoading(show) {
        const overlay = document.getElementById('loading-overlay');
        const refreshBtn = document.getElementById('refresh-btn');
        if (show) {
            overlay.classList.add('active');
            refreshBtn.disabled = true;
            refreshBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Loading...';
        } else {
            overlay.classList.remove('active');
            refreshBtn.disabled = false;
            refreshBtn.innerHTML = '<i class="fa fa-sync"></i> Refresh';
        }
    }

    // Allow Enter key to trigger refresh
    document.getElementById('date_from').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') loadCurrentCategory();
    });
    document.getElementById('date_to').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') loadCurrentCategory();
    });
</script>
@endsection