<div id="sidebar">
  <a href="index.php" class="sidebar-brand" style="background: linear-gradient(135deg, var(--staff-start), var(--staff-end));">
    <div class="sidebar-brand-icon" style="background: rgba(255,255,255,0.2);"><i class="fas fa-briefcase"></i></div>
    <div class="sidebar-brand-text">
      PERFECT GYM<br>
      <span class="sidebar-brand-sub">STAFF PORTAL</span>
    </div>
  </a>

  <ul>
    <li class="<?php if($page=='dashboard'){ echo 'active'; }?>"><a href="index.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a> </li>
    
    <li class="submenu <?php if($page=='member'){ echo 'open'; } ?>"> 
      <a href="#"><i class="fas fa-users"></i> <span>Manage Members</span></a>
      <ul>
        <li><a href="members.php">List All Members</a></li>
        <li><a href="member-entry.php">Member Entry Form</a></li>
        <li><a href="remove-member.php">Remove Member</a></li>
        <li><a href="edit-member.php">Update Details</a></li>
      </ul>
    </li>

    <li class="submenu <?php if($page=='equipment'){ echo 'open'; } ?>"> 
      <a href="#"><i class="fas fa-dumbbell"></i> <span>Gym Equipment</span></a>
      <ul>
        <li><a href="equipment.php">List Equipment</a></li>
        <li><a href="equipment-entry.php">Add Equipment</a></li>
        <li><a href="remove-equipment.php">Remove Equipment</a></li>
        <li><a href="edit-equipment.php">Update Details</a></li>
      </ul>
    </li>

    <li class="<?php if($page=='membersts'){ echo 'active'; }?>"><a href="member-status.php"><i class="fas fa-id-badge"></i> <span>Member Status</span></a></li>
    <li class="<?php if($page=='payment'){ echo 'active'; }?>"><a href="payment.php"><i class="fas fa-credit-card"></i> <span>Payments</span></a></li>
    <li class="<?php if($page=='attendance'){ echo 'active'; }?>"><a href="attendance.php"><i class="fas fa-calendar-check"></i> <span>Attendance</span></a></li>
  </ul>
</div>