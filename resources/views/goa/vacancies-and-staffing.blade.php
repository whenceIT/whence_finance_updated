@extends('layouts.master')
@section('title')
    GOA Manager - Vacancies and Staffing
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <p class="lead">Manage staffing levels and track open positions.</p>
        </div>
    </div>

    <style>
        .staffing-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1rem;
            justify-content: flex-end;
        }

        .staffing-action-btn {
            border: none;
            border-radius: 8px;
            padding: 0.8rem 1.25rem;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, #0069d9 0%, #0056b3 100%);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .staffing-action-btn.secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        }

        .staffing-action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            opacity: 0.95;
        }

        .staffing-nav-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 0;
        }

        .staffing-nav-btn {
            border: none;
            background: white;
            color: #6c757d;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.25rem;
        }

        .staffing-nav-btn:hover {
            background-color: rgba(0, 123, 255, 0.08);
            color: #495057;
            transform: translateY(-2px);
        }

        .staffing-nav-btn.active {
            background: linear-gradient(135deg, #e7f3ff 0%, #f0f7ff 100%);
            color: #007bff;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
            border-bottom: 3px solid #007bff;
        }

        .staffing-content-container {
            background: white;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 2rem;
        }

        .staffing-section {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .staffing-section.active {
            display: block;
        }

        .staffing-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            display: none;
            z-index: 1040;
        }

        .staffing-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: min(94vw, 680px);
            max-height: 90vh;
            overflow: hidden;
            display: none;
            z-index: 1050;
        }

        .staffing-modal-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.18);
            overflow: hidden;
        }

        .staffing-modal-header,
        .staffing-modal-footer {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .staffing-modal-footer {
            border-top: 1px solid #e9ecef;
            border-bottom: none;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        .staffing-modal-title {
            margin: 0;
            font-size: 1.95rem;
            font-weight: 700;
        }

        .staffing-modal-close {
            background: transparent;
            border: none;
            font-size: 1.5rem;
            line-height: 1;
            color: #495057;
            cursor: pointer;
        }

        .staffing-modal-body {
            padding: 1.5rem;
            max-height: 66vh;
            overflow-y: auto;
        }

        .staffing-modal-form-group {
            margin-bottom: 1rem;
        }

        .staffing-modal-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #343a40;
        }

        .staffing-modal-input,
        .staffing-modal-select,
        .staffing-modal-textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.75rem;
            font-size: 1.25rem;
            color: #495057;
            background: #f8f9fa;
        }

        .staffing-modal-textarea {
            min-height: 130px;
            resize: vertical;
        }

        .staffing-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .staffing-modal-submit,
        .staffing-modal-secondary {
            border: none;
            border-radius: 10rem;
            padding: 0.85rem 1.4rem;
            font-weight: 600;
            cursor: pointer;
        }

        .staffing-modal-submit {
            background: #007bff;
            color: #fff;
        }

        .staffing-modal-secondary {
            background: #f1f3f5;
            color: #495057;
        }

        .staffing-modal-submit:hover,
        .staffing-modal-secondary:hover {
            opacity: 0.95;
        }

        .staffing-modal-section {
            display: none;
        }

        .staffing-modal-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="staffing-actions">
        <button type="button" class="staffing-action-btn" data-modal="addPosition">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
            </svg>Add Open Position
        </button>
        <button type="button" class="staffing-action-btn secondary" data-modal="addDepartment">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
            </svg>Add Department
        </button>
        <button type="button" class="staffing-action-btn secondary" data-modal="addRole">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
            </svg>Add New Position
        </button>
    </div>

    <div class="staffing-nav-container" role="tablist">
        <button class="staffing-nav-btn active" data-section="positions" role="tab">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-briefcase-fill" viewBox="0 0 16 16">
            <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v1.384l7.614 2.03a1.5 1.5 0 0 0 .772 0L16 5.884V4.5A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5"/>
            <path d="M0 12.5A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5V6.85L8.129 8.947a.5.5 0 0 1-.258 0L0 6.85z"/>
            </svg>Open Positions
        </button>
        <button class="staffing-nav-btn" data-section="overview" role="tab">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
            </svg>Staffing Overview
        </button>
        <button class="staffing-nav-btn" data-section="breakdown" role="tab">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-building-fill-down" viewBox="0 0 16 16">
            <path d="M12.5 9a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7m.354 5.854 1.5-1.5a.5.5 0 0 0-.708-.708l-.646.647V10.5a.5.5 0 0 0-1 0v2.793l-.646-.647a.5.5 0 0 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0"/>
            <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v7.256A4.5 4.5 0 0 0 12.5 8a4.5 4.5 0 0 0-3.59 1.787A.5.5 0 0 0 9 9.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .39-.187A4.5 4.5 0 0 0 8.027 12H6.5a.5.5 0 0 0-.5.5V16H3a1 1 0 0 1-1-1zm2 1.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5m3 0v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5m3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5M7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5M4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z"/>
            </svg>Department Breakdown
        </button>
        <button class="staffing-nav-btn" data-section="hires" role="tab">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-briefcase" viewBox="0 0 16 16">
            <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5m1.886 6.914L15 7.151V12.5a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5V7.15l6.614 1.764a1.5 1.5 0 0 0 .772 0M1.5 4h13a.5.5 0 0 1 .5.5v1.616L8.129 7.948a.5.5 0 0 1-.258 0L1 6.116V4.5a.5.5 0 0 1 .5-.5"/>
            </svg>Recent Hires
        </button>
         <button class="staffing-nav-btn" data-section="all-positions" role="tab">
             <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list-ul" viewBox="0 0 16 16">
             <path fill-rule="evenodd" d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2m0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2m0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
             </svg>All Positions
         </button>
         <button class="staffing-nav-btn" data-section="managers" role="tab">
             <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-badge" viewBox="0 0 16 16">
             <path d="M6.5 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1zM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
             <path d="M4.5 0A2.5 2.5 0 0 0 2 2.5V14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2.5A2.5 2.5 0 0 0 11.5 0zM3 2.5A1.5 1.5 0 0 1 4.5 1h7A1.5 1.5 0 0 1 13 2.5v10.795a4.2 4.2 0 0 0-.776-.492C11.392 12.387 10.1 12 8 12s-3.392.387-4.224.803a4.2 4.2 0 0 0-.776.492z"/>
             </svg>Managers
         </button>
    </div>

    <div class="staffing-content-container" id="staffingTabsContent">
        <div class="staffing-section active" id="positions" role="tabpanel">
        <h5 style="display: inline-flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 1.5rem; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 10px 24px; border-radius: 60px; font-weight: 600; font-size: 1.25rem; box-shadow: 0 8px 20px -4px rgba(59, 130, 246, 0.3), 0 4px 8px -4px rgba(0, 0, 0, 0.05); letter-spacing: -0.01em; backdrop-filter: blur(2px); border: 1px solid rgba(255, 255, 255, 0.2); transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default; width: 100%; margin-left: auto; margin-right: auto;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-briefcase-fill" viewBox="0 0 16 16" style="filter: drop-shadow(0 1px 1px rgba(0,0,0,0.1));">
                <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v1.384l7.614 2.03a1.5 1.5 0 0 0 .772 0L16 5.884V4.5A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5"/>
                <path d="M0 12.5A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5V6.85L8.129 8.947a.5.5 0 0 1-.258 0L0 6.85z"/>
            </svg>
            Open Positions
        </h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Position ID</th>
                            <th>Office</th>
                            <th>Department</th>
                            <th>Position Title</th>
                            <th>Vacancies</th>
                            <th>Status</th>
                            <th>Posted Date</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vacancies as $vacancy)
                        <tr>
                                <td>
                                    @php
                                        $name = trim(explode('(', $vacancy->position->name)[0]);
                                        $words = explode(' ', $name);
                                        $initials = strtoupper(implode('', array_map(function($w) { return isset($w[0]) ? $w[0] : ''; }, $words)));
                                    @endphp
                                    {{ $initials }}{{ $vacancy->position->id }}
                                </td>
                            <td>{{ $vacancy->office->name ?? 'N/A' }}</td>
                            <td>{{ $vacancy->position->department->name ?? 'N/A' }}</td>
                            <td>{{ $vacancy->position->name }}</td>
                            <td>{{ $vacancy->num_of_vacancies }}</td>
                            <td>
                                @if($vacancy->status == 'Open')
                                    <span class="badge badge-success">Open</span>
                                @elseif($vacancy->status == 'In Review')
                                    <span class="badge badge-warning">In Review</span>
                                @else
                                    <span class="badge badge-danger">{{ $vacancy->status }}</span>
                                @endif
                            </td>
                                <td>{{ $vacancy->position->posted_date ? $vacancy->position->posted_date->diffForHumans() : 'N/A' }}</td>
                                <td>{{ $vacancy->position->date_added ? $vacancy->position->date_added->format('Y-m-d') : 'N/A' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('goa.position.remove', $vacancy->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                    <button class="btn btn-sm btn-info" onclick="viewPosition({{ $vacancy->position->id }})">View</button>
                                    <form method="POST" action="{{ route('goa.position.fill', $vacancy->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Fill Position</button>
                                    </form>
                                </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No open positions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="staffing-section" id="overview" role="tabpanel">
            <h5 style="display: inline-flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 1.5rem; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 10px 24px; border-radius: 60px; font-weight: 600; font-size: 1.25rem; box-shadow: 0 8px 20px -4px rgba(139, 92, 246, 0.3), 0 4px 8px -4px rgba(0, 0, 0, 0.05); letter-spacing: -0.01em; backdrop-filter: blur(2px); border: 1px solid rgba(255, 255, 255, 0.2); transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default; width: 100%; margin-left: auto; margin-right: auto;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16" style="filter: drop-shadow(0 1px 1px rgba(0,0,0,0.1));">
                    <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                </svg>
                Staffing Overview
            </h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Positions
                            <span class="badge badge-primary badge-pill">{{ $totalPositions }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Filled Positions
                            <span class="badge badge-success badge-pill">{{ $filledPositions }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Vacant Positions
                            <span class="badge badge-warning badge-pill">{{ $vacantPositions }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Positions in Recruitment
                            <span class="badge badge-info badge-pill">{{ $inProcessPositions }}</span>
                        </li>
                    </ul>
        </div>

        <div class="staffing-section" id="breakdown" role="tabpanel">
            <h5 style="display: inline-flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 1.5rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 10px 24px; border-radius: 60px; font-weight: 600; font-size: 1.25rem; box-shadow: 0 8px 20px -4px rgba(16, 185, 129, 0.3), 0 4px 8px -4px rgba(0, 0, 0, 0.05); letter-spacing: -0.01em; backdrop-filter: blur(2px); border: 1px solid rgba(255, 255, 255, 0.2); transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default; width: 100%; margin-left: auto; margin-right: auto;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-building-fill-down" viewBox="0 0 16 16" style="filter: drop-shadow(0 1px 1px rgba(0,0,0,0.1));">
                    <path d="M12.5 9a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7m.354 5.854 1.5-1.5a.5.5 0 0 0-.708-.708l-.646.647V10.5a.5.5 0 0 0-1 0v2.793l-.646-.647a.5.5 0 0 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0"/>
                    <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v7.256A4.5 4.5 0 0 0 12.5 8a4.5 4.5 0 0 0-3.59 1.787A.5.5 0 0 0 9 9.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .39-.187A4.5 4.5 0 0 0 8.027 12H6.5a.5.5 0 0 0-.5.5V16H3a1 1 0 0 1-1-1zm2 1.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5m3 0v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5m3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5M7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5M4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z"/>
                </svg>
                Department Breakdown
            </h5>
            <ul class="list-group list-group-flush">
                @forelse($departments as $dept)
                @php
                    $ratio = $dept->capacity > 0 ? $dept->filled_positions / $dept->capacity : ($dept->total_positions > 0 ? $dept->filled_positions / $dept->total_positions : 0);
                    $badgeClass = $ratio >= 1 ? 'badge-success' : ($ratio >= 0.8 ? 'badge-warning' : 'badge-danger');
                @endphp
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $dept->name }}
                    <span class="badge {{ $badgeClass }} badge-pill">{{ $dept->filled_positions }}/{{ $dept->capacity ?: $dept->total_positions }}</span>
                </li>
                @empty
                <li class="list-group-item d-flex justify-content-center">
                    No departments found.
                </li>
                @endforelse
            </ul>
        </div>

        <div class="staffing-section" id="hires" role="tabpanel">
            <h5 style="display: inline-flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 1.5rem; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; padding: 10px 24px; border-radius: 60px; font-weight: 600; font-size: 1.25rem; box-shadow: 0 8px 20px -4px rgba(99, 102, 241, 0.3), 0 4px 8px -4px rgba(0, 0, 0, 0.05); letter-spacing: -0.01em; backdrop-filter: blur(2px); border: 1px solid rgba(255, 255, 255, 0.2); transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default; width: 100%; margin-left: auto; margin-right: auto;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-briefcase" viewBox="0 0 16 16" style="filter: drop-shadow(0 1px 1px rgba(0,0,0,0.1));">
                    <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5m1.886 6.914L15 7.151V12.5a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5V7.15l6.614 1.764a1.5 1.5 0 0 0 .772 0M1.5 4h13a.5.5 0 0 1 .5.5v1.616L8.129 7.948a.5.5 0 0 1-.258 0L1 6.116V4.5a.5.5 0 0 1 .5-.5"/>
                </svg>
                Recent Hires
            </h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Hire Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- @foreach($recentHires as $hire)
                        <tr>
                            <td>{{ $hire->first_name . ' ' . $hire->last_name }}</td>
                            <td>{{ $hire->position->name ?? 'N/A' }}</td>
                            <td>{{ $hire->position->department->name ?? 'N/A' }}</td>
                            <td>{{ $hire->updated_at ? $hire->updated_at : 'N/A' }}</td>
                            <td><span class="badge badge-success">Active</span></td>
                        </tr>
                        @endforeach -->
                       
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="staffing-modal-backdrop" id="staffingModalBackdrop"></div>
    <div class="staffing-modal" id="staffingModal">
        <div class="staffing-modal-card">
            <div class="staffing-modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h4 class="staffing-modal-title" id="staffingModalTitle" style="color: white; margin-bottom: 0.25rem;">Add Open Position</h4>
                    <p class="text-muted small mb-0" id="staffingModalSubtitle" style="color: rgba(255,255,255,0.8);">Create a new vacancy or department entry quickly.</p>
                </div>
                <button type="button" class="staffing-modal-close" data-dismiss="staffing-modal" style="color: white;">×</button>
            </div>
            <div class="staffing-modal-body">
                <!-- Position Form -->
                <form id="positionForm" method="POST" action="{{ route('staff.update-position') }}">
                    @csrf
                    <div class="staffing-modal-section active" data-type="addPosition">
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="positionId">Select Position</label>
                            <select class="staffing-modal-select" id="positionId" name="positionId" required>
                                <option value="">-- Select Position --</option>
                                @foreach(\App\Models\Position::all() as $pos)
                                    <option value="{{ $pos->id }}">{{ $pos->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="officeId">Office</label>
                            <select class="staffing-modal-select" id="officeId" name="officeId" required>
                                <option value="">-- Select Office --</option>
                                @foreach($offices as $office)
                                    <option value="{{ $office->id }}">{{ $office->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="numOfVacancies">Number of Vacancies</label>
                            <input class="staffing-modal-input" id="numOfVacancies" name="numOfVacancies" type="number" min="0" placeholder="0">
                        </div>
                    </div>
                </form>

                <!-- Department Form -->
                <form id="departmentForm" method="POST" action="{{ route('staff.store-department') }}">
                    @csrf
                    <div class="staffing-modal-section" data-type="addDepartment">
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="departmentName">Department Name</label>
                            <input class="staffing-modal-input" id="departmentName" name="departmentName" type="text" placeholder="Human Resources" required>
                        </div>
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="departmentHead">Department Head</label>
                            <input class="staffing-modal-input" id="departmentHead" name="departmentHead" type="text" placeholder="Jane Smith" required>
                        </div>
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="departmentCapacity">Current Capacity</label>
                            <input class="staffing-modal-input" id="departmentCapacity" name="departmentCapacity" type="number" placeholder="50" required>
                        </div>
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="departmentNotes">Notes</label>
                            <textarea class="staffing-modal-textarea" id="departmentNotes" name="departmentNotes" placeholder="Optional notes about the department."></textarea>
                        </div>
                    </div>
                </form>

                <!-- Role Form -->
                <form id="roleForm" method="POST" action="{{ route('staff.store-role') }}">
                    @csrf
                    <div class="staffing-modal-section" data-type="addRole">
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="roleTitle">New Position Title</label>
                            <input class="staffing-modal-input" id="roleTitle" name="roleTitle" type="text" placeholder="IT Support Specialist" required>
                        </div>
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="roleDepartment">Department</label>
                            <select class="staffing-modal-select" id="roleDepartment" name="roleDepartment" required>
                                <option value="">Select a Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="roleApproved">Approved Capacity</label>
                            <input class="staffing-modal-input" id="roleApproved" name="roleApproved" type="number" min="0" value="0" placeholder="0">
                            <small class="text-muted">Total approved headcount for this position organisation-wide.</small>
                        </div>
                        <div class="staffing-modal-form-group">
                            <label class="staffing-modal-label" for="roleDescription">Description</label>
                            <textarea class="staffing-modal-textarea" id="roleDescription" name="roleDescription" placeholder="Describe the new role and responsibilities."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="staffing-modal-footer">
                <button type="button" class="staffing-modal-secondary" data-dismiss="staffing-modal">Cancel</button>
                <button type="submit" class="staffing-modal-submit" form="staffingModalForm">Save</button>
            </div>
        </div>
    </div>

    <script>
        const staffingModalBackdrop = document.getElementById('staffingModalBackdrop');
        const staffingModal = document.getElementById('staffingModal');
        const staffingModalTitle = document.getElementById('staffingModalTitle');
        const staffingModalSections = document.querySelectorAll('.staffing-modal-section');

        const modalConfig = {
            addPosition: {
                title: 'Add Open Position',
                subtitle: 'Create a new vacancy and track its details.',
            },
            addDepartment: {
                title: 'Add Department',
                subtitle: 'Register a new department for your staffing structure.',
            },
            addRole: {
                title: 'Add New Position',
                subtitle: 'Define a new role for future hiring.',
            }
        };

        function openStaffingModal(type) {
            const config = modalConfig[type] || modalConfig.addPosition;
            staffingModalTitle.textContent = config.title;
            document.getElementById('staffingModalSubtitle').textContent = config.subtitle;
            const submitButton = document.querySelector('.staffing-modal-submit');
            if (type === 'addPosition') {
                submitButton.setAttribute('form', 'positionForm');
            } else if (type === 'addDepartment') {
                submitButton.setAttribute('form', 'departmentForm');
            } else if (type === 'addRole') {
                submitButton.setAttribute('form', 'roleForm');
            }
            staffingModalSections.forEach(section => {
                section.classList.toggle('active', section.dataset.type === type);
            });
            staffingModalBackdrop.style.display = 'block';
            staffingModal.style.display = 'block';
        }

        function closeStaffingModal() {
            staffingModalBackdrop.style.display = 'none';
            staffingModal.style.display = 'none';
        }

        document.querySelectorAll('[data-modal]').forEach(button => {
            button.addEventListener('click', () => {
                openStaffingModal(button.dataset.modal);
            });
        });

        document.querySelectorAll('[data-dismiss="staffing-modal"]').forEach(button => {
            button.addEventListener('click', closeStaffingModal);
        });

        staffingModalBackdrop.addEventListener('click', closeStaffingModal);

        // Form submits to server

        document.querySelectorAll('.staffing-nav-btn').forEach(button => {
            button.addEventListener('click', function() {
                const sectionId = this.getAttribute('data-section');
                
                // Remove active class from all buttons and sections
                document.querySelectorAll('.staffing-nav-btn').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.staffing-section').forEach(section => section.classList.remove('active'));
                
                // Add active class to clicked button and corresponding section
                this.classList.add('active');
                document.getElementById(sectionId).classList.add('active');
            });
        });

        function viewPosition(id) {
            fetch(`{{ url('goa_dashboard/position') }}/${id}`)
                .then(response => {
                    if (!response.ok) throw new Error('Server returned ' + response.status);
                    return response.json();
                })
                .then(data => {
                    document.getElementById('modalPositionId').textContent = data.id;
                    document.getElementById('modalPositionName').textContent = data.name;
                    document.getElementById('modalDepartment').textContent = data.department || 'N/A';
                    document.getElementById('modalStatus').textContent = data.status || 'N/A';
                    document.getElementById('modalJobDescription').textContent = data.job_description || 'N/A';
                    document.getElementById('modalPostedDate').textContent = data.posted_date || 'N/A';
                    document.getElementById('modalDateAdded').textContent = data.date_added || 'N/A';
                    document.getElementById('modalIsVacant').textContent = data.is_vacant ? 'Yes' : 'No';
                    document.getElementById('modalNumVacancies').textContent = data.num_of_vacancies || 0;
                    document.getElementById('modalNumActive').textContent = data.num_of_active || 0;
                    $('#positionModal').modal('show');
                })
                .catch(err => {
                    alert('Could not load position details. Please try again.');
                    console.error('viewPosition error:', err);
                });
        }
    </script>

    <!-- Position Details Modal -->
    <div class="modal fade" id="positionModal" tabindex="-1" role="dialog" aria-labelledby="positionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="positionModalLabel">Position Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Position ID:</strong> <span id="modalPositionId"></span></p>
                            <p><strong>Name:</strong> <span id="modalPositionName"></span></p>
                            <p><strong>Department:</strong> <span id="modalDepartment"></span></p>
                            <p><strong>Status:</strong> <span id="modalStatus"></span></p>
                            <p><strong>Posted Date:</strong> <span id="modalPostedDate"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date Added:</strong> <span id="modalDateAdded"></span></p>
                            <p><strong>Is Vacant:</strong> <span id="modalIsVacant"></span></p>
                            <p><strong>Number of Vacancies:</strong> <span id="modalNumVacancies"></span></p>
                            <p><strong>Number of Active:</strong> <span id="modalNumActive"></span></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <p><strong>Job Description:</strong></p>
                            <p id="modalJobDescription"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ── All Positions tab section ──────────────────────────────── --}}
    {{-- Injected just before @endsection so it sits inside the content block --}}
    <div class="staffing-section" id="all-positions" role="tabpanel">
        <h5 style="display:inline-flex;align-items:center;justify-content:center;gap:10px;margin-bottom:1.5rem;background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);color:white;padding:10px 24px;border-radius:60px;font-weight:600;font-size:1.25rem;box-shadow:0 8px 20px -4px rgba(245,158,11,.3),0 4px 8px -4px rgba(0,0,0,.05);width:100%;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-list-ul" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2m0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2m0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
            </svg>
            All Positions
        </h5>

        <div class="table-responsive">
            <table class="table table-striped table-hover" id="allPositionsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Position Title</th>
                        <th>Department</th>
                        <th class="text-right">Approved</th>
                        <th class="text-right">Active</th>
                        <th class="text-right">Vacancies</th>
                        <th>Status</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allPositions as $pos)
                        <tr>
                            <td>{{ $pos->id }}</td>
                            <td><strong>{{ $pos->name }}</strong></td>
                            <td>{{ $pos->department->name ?? '&mdash;' }}</td>
                            <td class="text-right">{{ $pos->approved }}</td>
                            <td class="text-right">{{ $pos->num_of_active }}</td>
                            <td class="text-right">{{ $pos->num_of_vacancies }}</td>
                            <td>
                                @if($pos->status === 'Active')
                                    <span class="badge badge-success">Active</span>
                                @elseif($pos->status === 'Open')
                                    <span class="badge badge-warning">Open</span>
                                @else
                                    <span class="badge badge-secondary">{{ $pos->status ?? 'N/A' }}</span>
                                @endif
                            </td>
                            <td>{{ $pos->date_added ? $pos->date_added->format('Y-m-d') : '&mdash;' }}</td>
                            <td>
                                <button type="button"
                                        class="btn btn-xs btn-info"
                                        onclick="openEditPositionModal({{ json_encode([
                                            'id'          => $pos->id,
                                            'name'        => $pos->name,
                                            'department'  => $pos->department_id,
                                            'approved'    => $pos->approved,
                                            'description' => $pos->job_description,
                                            'status'      => $pos->status,
                                        ]) }})">
                                    <i class="fa fa-pencil"></i> Edit
                                </button>
                                <form method="POST"
                                      action="{{ route('staff.destroy-role', $pos->id) }}"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete position \'{{ addslashes($pos->name) }}\'? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">No positions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Managers tab section --}}
    <div class="staffing-section" id="managers" role="tabpanel">
        <h5 style="display:inline-flex;align-items:center;justify-content:center;gap:10px;margin-bottom:1.5rem;background:linear-gradient(135deg,#0ea5e9 0%,#0284c7 100%);color:white;padding:10px 24px;border-radius:60px;font-weight:600;font-size:1.25rem;width:100%;">Managers</h5>
        <button type="button" id="autoAssignPositionsBtn" class="btn btn-sm btn-success mb-3" style="float:right;">
            Auto Assign Position
        </button>
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="managersTable">
                <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Office</th><th>Status</th><th>Job Position</th><th>Actions</th></tr></thead>
                <tbody><tr><td colspan="8" class="text-center">Loading...</td></tr></tbody>
            </table>
        </div>
    </div>

    {{-- Manager Position Modal --}}
    <div class="staffing-modal-backdrop" id="managerPositionBackdrop"></div>
    <div class="staffing-modal" id="managerPositionModal">
        <div class="staffing-modal-card">
            <div class="staffing-modal-header"><h4 class="staffing-modal-title">Update Position</h4></div>
            <div class="staffing-modal-body">
                <form id="managerPositionForm" method="POST" action="">
                    @csrf
                    <div class="staffing-modal-form-group">
                        <label class="staffing-modal-label">Position</label>
                        <select class="staffing-modal-select" name="position_id" required>
                            <option value="">-- Select Position --</option>
                            @foreach(\App\Models\Position::all() as $pos)
                                <option value="{{ $pos->id }}">{{ $pos->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="staffing-modal-actions">
                        <button type="button" class="staffing-modal-secondary" onclick="document.getElementById('managerPositionBackdrop').style.display='none';document.getElementById('managerPositionModal').style.display='none';">Cancel</button>
                        <button type="submit" class="staffing-modal-submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Position Modal --}}
    <div class="staffing-modal-backdrop" id="editPositionBackdrop"></div>
    <div class="staffing-modal" id="editPositionModal">
        <div class="staffing-modal-card">
            <div class="staffing-modal-header" style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);color:white;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <h4 class="staffing-modal-title" style="color:white;margin-bottom:.25rem;">Edit Position</h4>
                    <p class="small mb-0" style="color:rgba(255,255,255,.8);">Update position details and approved headcount.</p>
                </div>
                <button type="button" class="staffing-modal-close" id="editPositionClose" style="color:white;">&times;</button>
            </div>
            <div class="staffing-modal-body">
                <form id="editPositionForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="staffing-modal-form-group">
                        <label class="staffing-modal-label" for="editRoleTitle">Position Title</label>
                        <input class="staffing-modal-input" id="editRoleTitle" name="roleTitle" type="text" required>
                    </div>
                    <div class="staffing-modal-form-group">
                        <label class="staffing-modal-label" for="editRoleDepartment">Department</label>
                        <select class="staffing-modal-select" id="editRoleDepartment" name="roleDepartment">
                            <option value="">No Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="staffing-modal-form-group">
                        <label class="staffing-modal-label" for="editRoleApproved">Approved Capacity</label>
                        <input class="staffing-modal-input" id="editRoleApproved" name="roleApproved" type="number" min="0">
                    </div>
                    <div class="staffing-modal-form-group">
                        <label class="staffing-modal-label" for="editRoleStatus">Status</label>
                        <select class="staffing-modal-select" id="editRoleStatus" name="roleStatus">
                            <option value="Active">Active</option>
                            <option value="Open">Open</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="staffing-modal-form-group">
                        <label class="staffing-modal-label" for="editRoleDescription">Description</label>
                        <textarea class="staffing-modal-textarea" id="editRoleDescription" name="roleDescription"></textarea>
                    </div>
                </form>
            </div>
            <div class="staffing-modal-footer">
                <button type="button" class="staffing-modal-secondary" id="editPositionCancel">Cancel</button>
                <button type="submit" class="staffing-modal-submit" form="editPositionForm">
                    <i class="fa fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </div>

    <script>
        // ── All-positions tab: wire section into existing nav switcher ──────
        // (The existing nav-btn click listener handles .active toggling already,
        //  but the new section was appended outside #staffingTabsContent.
        //  Move it in on DOMContentLoaded.)
        document.addEventListener('DOMContentLoaded', function () {
            var container = document.getElementById('staffingTabsContent');
            var section   = document.getElementById('all-positions');
            if (container && section && section.parentNode !== container) {
                container.appendChild(section);
            }
            var managersSection = document.getElementById('managers');
            if (container && managersSection && managersSection.parentNode !== container) {
                container.appendChild(managersSection);
            }
            loadManagersTable();

            // ── Auto Assign Position ────────────────────────────────────────────
            var autoAssignPositionsBtn = document.getElementById('autoAssignPositionsBtn');
            if (autoAssignPositionsBtn) {
                autoAssignPositionsBtn.addEventListener('click', function() {
                    var btn = this;
                    var originalText = btn.textContent;
                    btn.disabled = true;
                    btn.textContent = 'Assigning...';

                    fetch('{{ route('goa.auto-assign-positions') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                ? document.querySelector('meta[name="csrf-token"]').content
                                : '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                    })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        btn.disabled = false;
                        btn.textContent = originalText;
                        if (data.success) {
                            alert(data.message || 'Positions auto-assigned.');
                            loadManagersTable();
                        } else {
                            alert(data.message || 'Auto-assign failed.');
                        }
                    })
                    .catch(function() {
                        btn.disabled = false;
                        btn.textContent = originalText;
                        alert('An error occurred during auto-assign.');
                    });
                });
            }

            function loadManagersTable() {
                fetch('https://smartbackend.whencefinancesystem.com/api/remuneration/managers')
                    .then(r => r.json())
                    .then(data => {
                        var rows = (data.data || []).map(function(m, i){
                            return '<tr><td>'+(i+1)+'</td><td>'+ (m.first_name||'') +' '+ (m.last_name||'') +'</td><td>'+ (m.email||'') +'</td><td>'+ (m.phone||'') +'</td><td>'+ (m.office_name||'') +'</td><td>'+ (m.status||'') +'</td><td>'+ (m.job_position||'N/A') +'</td><td><button class="btn btn-sm btn-primary" onclick="openManagerPositionModal('+m.id+')">Update Position</button></td></tr>';
                        }).join('');
                        var tbody = document.querySelector('#managersTable tbody');
                        if (tbody) tbody.innerHTML = rows || '<tr><td colspan="8" class="text-center">No managers found.</td></tr>';
                    }).catch(function(){ var tbody = document.querySelector('#managersTable tbody'); if(tbody) tbody.innerHTML = '<tr><td colspan="8" class="text-center">Failed to load.</td></tr>'; });
            }
        });

        // ── Manager Position Modal ──────────────────────────────────────────
        var managerPositionBaseUrl = '{{ url('goa_dashboard/personnel') }}';
        var managerPositionUserId  = null;

        function openManagerPositionModal(userId) {
            managerPositionUserId = userId;
            document.getElementById('managerPositionBackdrop').style.display = 'block';
            document.getElementById('managerPositionModal').style.display    = 'block';
        }

        document.getElementById('managerPositionBackdrop').addEventListener('click', function() {
            document.getElementById('managerPositionBackdrop').style.display = 'none';
            document.getElementById('managerPositionModal').style.display    = 'none';
        });

        document.getElementById('managerPositionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            var positionId  = this.querySelector('[name="position_id"]').value;
            var submitBtn   = this.querySelector('[type="submit"]');
            var url         = managerPositionBaseUrl + '/' + managerPositionUserId + '/assign-position';

            submitBtn.disabled    = true;
            submitBtn.textContent = 'Saving...';

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') 
                                    ? document.querySelector('meta[name="csrf-token"]').content 
                                    : '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    user_id: managerPositionUserId,
                    position_id: positionId
                })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                submitBtn.disabled    = false;
                submitBtn.textContent = 'Save';
                if (data.success) {
                    document.getElementById('managerPositionBackdrop').style.display = 'none';
                    document.getElementById('managerPositionModal').style.display    = 'none';
                    // refresh the managers table row if possible
                    var tbody = document.querySelector('#managersTable tbody');
                    if (tbody) {
                        var rows = tbody.querySelectorAll('tr');
                        rows.forEach(function(row) {
                            var btn = row.querySelector('button[onclick*="openManagerPositionModal(' + managerPositionUserId + ')"]');
                            if (btn && data.position_name) {
                                var cells = row.querySelectorAll('td');
                                if (cells[6]) cells[6].textContent = data.position_name;
                            }
                        });
                    }
                    alert(data.message || 'Position updated successfully.');
                } else {
                    alert(data.message || 'Failed to update position.');
                }
            })
            .catch(function() {
                submitBtn.disabled    = false;
                submitBtn.textContent = 'Save';
                alert('An error occurred. Please try again.');
            });
        });

        // ── Edit Position Modal ──────────────────────────────────────────────
        var editPositionBaseUrl = '{{ url('goa_dashboard/staff/role') }}';
        var editBackdrop = document.getElementById('editPositionBackdrop');
        var editModal    = document.getElementById('editPositionModal');
        var editForm     = document.getElementById('editPositionForm');

        function openEditPositionModal(data) {
            document.getElementById('editRoleTitle').value       = data.name       || '';
            document.getElementById('editRoleDepartment').value  = data.department || '';
            document.getElementById('editRoleApproved').value    = data.approved   || 0;
            document.getElementById('editRoleStatus').value      = data.status     || 'Active';
            document.getElementById('editRoleDescription').value = data.description || '';
            editForm.setAttribute('action', editPositionBaseUrl + '/' + data.id + '/update');
            editBackdrop.style.display = 'block';
            editModal.style.display    = 'block';
        }

        function closeEditPositionModal() {
            editBackdrop.style.display = 'none';
            editModal.style.display    = 'none';
        }

        document.getElementById('editPositionClose').addEventListener('click',  closeEditPositionModal);
        document.getElementById('editPositionCancel').addEventListener('click', closeEditPositionModal);
        editBackdrop.addEventListener('click', closeEditPositionModal);
    </script>
@endsection
