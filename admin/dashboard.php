<?php include 'navbar.php'; ?>

<style>
  :root {
    --navy:   #0a0e1a;
    --steel:  #1c2333;
    --gold:   #c9a84c;
    --gold-lt:#e8c96b;
    --smoke:  #a8b0c0;
    --white:  #f0f2f5;
    --bg:     #f2f3f5;
  }

  .dashboard-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.2rem;
    color: var(--navy);
    letter-spacing: 1.5px;
    margin-bottom: 4px;
  }

  .dashboard-sub {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 30px;
  }

  .stat-card {
    background: #fff;
    border-top: 3px solid var(--gold);
    padding: 20px 18px;
    border-radius: 2px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-align: center;
    height: 100%;
  }

  .stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  }

  .stat-card .stat-icon {
    font-size: 2rem;
    color: var(--gold);
    display: block;
    margin-bottom: 8px;
  }

  .stat-card h6 {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #888;
    font-weight: 600;
  }

  .stat-card .stat-number {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.8rem;
    color: var(--navy);
    line-height: 1.2;
  }

  .section-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.6rem;
    color: var(--navy);
    letter-spacing: 1px;
    margin-top: 40px;
    margin-bottom: 18px;
    border-bottom: 2px solid var(--gold);
    padding-bottom: 8px;
  }

  .btn-gold {
    background: var(--gold);
    color: var(--navy);
    font-weight: 700;
    font-size: 0.72rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: none;
    padding: 10px 20px;
    border-radius: 2px;
    transition: background 0.25s, transform 0.2s;
    width: 100%;
  }

  .btn-gold:hover {
    background: var(--gold-lt);
    color: var(--navy);
    transform: translateY(-2px);
  }

  .btn-gold-outline {
    background: transparent;
    color: var(--navy);
    font-weight: 600;
    font-size: 0.72rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: 1px solid var(--gold);
    padding: 9px 20px;
    border-radius: 2px;
    transition: all 0.25s;
    width: 100%;
  }

  .btn-gold-outline:hover {
    background: var(--gold);
    color: var(--navy);
  }

  .table-admin {
    font-size: 0.85rem;
  }

  .table-admin th {
    background: var(--navy);
    color: var(--white);
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.7rem;
    letter-spacing: 1px;
    padding: 12px 14px;
    border: none;
  }

  .table-admin td {
    padding: 12px 14px;
    vertical-align: middle;
    border-color: #e9ecef;
  }

  .badge-status {
    padding: 4px 14px;
    border-radius: 2px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .badge-status.approved { background: #d4edda; color: #155724; }
  .badge-status.pending { background: #fff3cd; color: #856404; }
  .badge-status.rejected { background: #f8d7da; color: #721c24; }
  .badge-status.interview { background: #d1ecf1; color: #0c5460; }

  .activity-item {
    padding: 10px 0;
    border-bottom: 1px dashed #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.88rem;
  }

  .activity-item:last-child {
    border-bottom: none;
  }

  .activity-item .time {
    color: #999;
    font-size: 0.75rem;
  }

  .team-card {
    background: #fff;
    border-left: 3px solid var(--gold);
    padding: 14px 18px;
    border-radius: 2px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    display: flex;
    align-items: center;
    gap: 14px;
    transition: transform 0.3s;
    height: 100%;
  }

  .team-card:hover {
    transform: translateY(-3px);
  }

  .team-card img {
    width: 42px;
    height: 42px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid var(--gold);
  }

  .team-card .name {
    font-weight: 600;
    color: var(--navy);
    font-size: 0.9rem;
  }

  .team-card .role {
    font-size: 0.78rem;
    color: #888;
  }

  @media (max-width: 768px) {
    .dashboard-title { font-size: 1.6rem; }
    .stat-card .stat-number { font-size: 2rem; }
    .section-title { font-size: 1.3rem; }
  }
</style>

<div class="container-fluid px-0">

  <h2 class="dashboard-title">Welcome, Admin!</h2>
  <p class="dashboard-sub">This is your UNM Security Services dashboard. Everything at your command.</p>

  <!-- ── Stats ── -->
  <div class="section-title">Overview Statistics</div>
  <div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
      <div class="stat-card">
        <i class="bi bi-shield-lock-fill stat-icon"></i>
        <h6>Total Services</h6>
        <div class="stat-number">12</div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="stat-card">
        <i class="bi bi-briefcase-fill stat-icon"></i>
        <h6>Job Applications</h6>
        <div class="stat-number">24</div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="stat-card">
        <i class="bi bi-envelope-paper stat-icon"></i>
        <h6>New Messages</h6>
        <div class="stat-number">7</div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="stat-card">
        <i class="bi bi-people-fill stat-icon"></i>
        <h6>Active Guards</h6>
        <div class="stat-number">56</div>
      </div>
    </div>
  </div>

  <!-- ── Quick Actions ── -->
  <div class="section-title">Quick Actions</div>
  <div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
      <button class="btn-gold"><i class="bi bi-plus-circle me-1"></i> Add Service</button>
    </div>
    <div class="col-md-3 col-6">
      <button class="btn-gold-outline"><i class="bi bi-eye me-1"></i> View Apps</button>
    </div>
    <div class="col-md-3 col-6">
      <button class="btn-gold-outline"><i class="bi bi-envelope me-1"></i> Messages</button>
    </div>
    <div class="col-md-3 col-6">
      <button class="btn-gold-outline"><i class="bi bi-people me-1"></i> Manage Team</button>
    </div>
  </div>

  <!-- ── Recent Applications ── -->
  <div class="section-title">Recent Job Applications</div>
  <div class="table-responsive mb-4">
    <table class="table table-bordered table-hover table-admin">
      <thead>
        <tr>
          <th>Name</th>
          <th>Position</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>Ali Khan</strong></td>
          <td>Security Guard</td>
          <td><span class="badge-status approved">Approved</span></td>
          <td>2025-07-24</td>
          <td><button class="btn btn-sm btn-outline-secondary" style="border-color:var(--gold);color:var(--gold);">View</button></td>
        </tr>
        <tr>
          <td><strong>Hassan Raza</strong></td>
          <td>Driver</td>
          <td><span class="badge-status pending">Pending</span></td>
          <td>2025-07-23</td>
          <td><button class="btn btn-sm btn-outline-secondary" style="border-color:var(--gold);color:var(--gold);">View</button></td>
        </tr>
        <tr>
          <td><strong>Usman Ali</strong></td>
          <td>Supervisor</td>
          <td><span class="badge-status rejected">Rejected</span></td>
          <td>2025-07-22</td>
          <td><button class="btn btn-sm btn-outline-secondary" style="border-color:var(--gold);color:var(--gold);">View</button></td>
        </tr>
        <tr>
          <td><strong>Fatima Zahra</strong></td>
          <td>Patrol Officer</td>
          <td><span class="badge-status approved">Approved</span></td>
          <td>2025-07-21</td>
          <td><button class="btn btn-sm btn-outline-secondary" style="border-color:var(--gold);color:var(--gold);">View</button></td>
        </tr>
        <tr>
          <td><strong>Ahmed Bilal</strong></td>
          <td>Front Desk Security</td>
          <td><span class="badge-status interview">Interview</span></td>
          <td>2025-07-20</td>
          <td><button class="btn btn-sm btn-outline-secondary" style="border-color:var(--gold);color:var(--gold);">View</button></td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- ── Activity Feed ── -->
  <div class="section-title">Activity Feed</div>
  <div class="bg-white p-3 mb-4" style="border-top:3px solid var(--gold);border-radius:2px;">
    <div class="activity-item">
      <span><i class="bi bi-check-circle-fill text-success me-2"></i> New message received from client</span>
      <span class="time">5 min ago</span>
    </div>
    <div class="activity-item">
      <span><i class="bi bi-arrow-repeat text-warning me-2"></i> Service schedule updated</span>
      <span class="time">1 hour ago</span>
    </div>
    <div class="activity-item">
      <span><i class="bi bi-file-earmark-person text-info me-2"></i> New application from Aisha Khan</span>
      <span class="time">2 hours ago</span>
    </div>
    <div class="activity-item">
      <span><i class="bi bi-exclamation-triangle text-danger me-2"></i> Incident report filed</span>
      <span class="time">Yesterday</span>
    </div>
    <div class="activity-item">
      <span><i class="bi bi-graph-up text-primary me-2"></i> Monthly review completed</span>
      <span class="time">Yesterday</span>
    </div>
  </div>

  <!-- ── Team Members ── -->
  <div class="section-title">Team Members</div>
  <div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
      <div class="team-card">
        <img src="https://i.pravatar.cc/100?img=1" alt="Team">
        <div>
          <div class="name">Ahmed Zafar</div>
          <div class="role">Operations Head</div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-6">
      <div class="team-card">
        <img src="https://i.pravatar.cc/100?img=5" alt="Team">
        <div>
          <div class="name">Sana Mirza</div>
          <div class="role">HR Manager</div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-6">
      <div class="team-card">
        <img src="https://i.pravatar.cc/100?img=7" alt="Team">
        <div>
          <div class="name">Zahid Malik</div>
          <div class="role">Security Coordinator</div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-6">
      <div class="team-card">
        <img src="https://i.pravatar.cc/100?img=11" alt="Team">
        <div>
          <div class="name">Maria Usman</div>
          <div class="role">Finance Lead</div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-6">
      <div class="team-card">
        <img src="https://i.pravatar.cc/100?img=15" alt="Team">
        <div>
          <div class="name">Bilal Ali</div>
          <div class="role">Client Relations</div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-6">
      <div class="team-card">
        <img src="https://i.pravatar.cc/100?img=19" alt="Team">
        <div>
          <div class="name">Sara Nadeem</div>
          <div class="role">Training Specialist</div>
        </div>
      </div>
    </div>
  </div>

</div>

<?php include 'footer.php'; ?>