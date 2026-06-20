@extends('layouts.admin')

@section('title', 'Admin Intelligence Dashboard | MT E-Commerce')

@section('content')

        <!-- Stats Row -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="admin-card-stat">
                    <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="h1 fw-800 mb-1">2.4k</div>
                    <div class="text-muted small fw-bold text-uppercase">Active Users</div>
                    <div class="mt-3 small text-success fw-bold">
                        <i class="fas fa-arrow-up me-1"></i> 12% vs last month
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="admin-card-stat">
                    <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                        <i class="fas fa-cart-shopping"></i>
                    </div>
                    <div class="h1 fw-800 mb-1">856</div>
                    <div class="text-muted small fw-bold text-uppercase">Total Orders</div>
                    <div class="mt-3 small text-success fw-bold">
                        <i class="fas fa-arrow-up me-1"></i> 8.4% vs last month
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="admin-card-stat">
                    <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-sack-dollar"></i>
                    </div>
                    <div class="h1 fw-800 mb-1">$42.8k</div>
                    <div class="text-muted small fw-bold text-uppercase">Gross Revenue</div>
                    <div class="mt-3 small text-danger fw-bold">
                        <i class="fas fa-arrow-down me-1"></i> 2.1% vs last month
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="admin-card-stat">
                    <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div class="h1 fw-800 mb-1">99.9%</div>
                    <div class="text-muted small fw-bold text-uppercase">System Uptime</div>
                    <div class="mt-3 small text-muted fw-bold">
                        Optimized Performance
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Table Placeholder -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-table-wrapper">
                    <div class="px-4 py-4 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="fw-800 mb-0">System Activity</h5>
                        <a href="#" class="btn btn-sm btn-light rounded-3 fw-bold">View Report</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table admin-table-premium">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Status</th>
                                    <th>Timestamp</th>
                                    <th class="text-end">Trace</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="fw-bold">Database Backup</div>
                                        <div class="text-muted small">Daily automated backup</div>
                                    </td>
                                    <td><span class="badge bg-success-subtle text-success rounded-pill px-3">Completed</span></td>
                                    <td class="text-muted">Today, 04:00 AM</td>
                                    <td class="text-end"><i class="fas fa-chevron-right text-light"></i></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="fw-bold">Security Audit</div>
                                        <div class="text-muted small">Full system scan</div>
                                    </td>
                                    <td><span class="badge bg-info-subtle text-info rounded-pill px-3">In Progress</span></td>
                                    <td class="text-muted">Today, 02:15 AM</td>
                                    <td class="text-end"><i class="fas fa-chevron-right text-light"></i></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="fw-bold">New Seller Verified</div>
                                        <div class="text-muted small">Ali Raza Store</div>
                                    </td>
                                    <td><span class="badge bg-success-subtle text-success rounded-pill px-3">Verified</span></td>
                                    <td class="text-muted">Yesterday, 11:40 PM</td>
                                    <td class="text-end"><i class="fas fa-chevron-right text-light"></i></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="admin-card-stat h-100">
                    <h5 class="fw-800 mb-4">Security Overview</h5>
                    <div class="d-flex flex-column gap-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="p-2 bg-rose-subtle text-danger rounded-3"><i class="fas fa-shield-virus"></i></div>
                            <div>
                                <div class="fw-bold small">Firewall Status</div>
                                <div class="text-success small fw-bold">Active & Shielded</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="p-2 bg-indigo-subtle text-primary rounded-3"><i class="fas fa-fingerprint"></i></div>
                            <div>
                                <div class="fw-bold small">Auth Encryption</div>
                                <div class="text-primary small fw-bold">AES-256-GCM</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="p-2 bg-amber-subtle text-warning rounded-3"><i class="fas fa-triangle-exclamation"></i></div>
                            <div>
                                <div class="fw-bold small">Failed Logins</div>
                                <div class="text-muted small fw-bold">0 detected</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection
