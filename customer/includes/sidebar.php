<div id="sidebar">
  <a href="index.php" class="sidebar-brand" style="background: linear-gradient(135deg, var(--cust-start), var(--cust-end));">
    <div class="sidebar-brand-icon" style="background: rgba(255,255,255,0.2);"><i class="fas fa-user"></i></div>
    <div class="sidebar-brand-text">
      PERFECT GYM<br>
      <span class="sidebar-brand-sub">CUSTOMER PORTAL</span>
    </div>
  </a>

  <ul>
    <li class="<?php if($page=='dashboard'){ echo 'active'; }?>"><a href="index.php"><i class="fas fa-home"></i> <span>Dashboard</span></a> </li>
    <li class="<?php if($page=='todo'){ echo 'active'; }?>"> <a href="to-do.php"><i class="fas fa-pencil-alt"></i> <span>To-Do List</span></a></li>
    <li class="<?php if($page=='reminder'){ echo 'active'; }?>"><a href="customer-reminder.php"><i class="fas fa-clock"></i> <span>Reminders</span></a></li>
    <li class="<?php if($page=='announcement'){ echo 'active'; }?>"><a href="announcement.php"><i class="fas fa-bullhorn"></i> <span>Announcements</span></a></li>
    <li class="<?php if($page=='report'){ echo 'active'; }?>"><a href="my-report.php"><i class="fas fa-file-invoice"></i> <span>My Reports</span></a></li>
  </ul>
</div>