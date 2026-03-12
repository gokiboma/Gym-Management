<div id="sidebar">
  <a href="index.php" class="sidebar-brand">
    <div class="sidebar-brand-icon"><i class="fas fa-dumbbell"></i></div>
    <div class="sidebar-brand-text">
      PERFECT GYM<br>
      <span class="sidebar-brand-sub">ADMIN PORTAL</span>
    </div>
  </a>

  <ul>
    <li class="<?php if($page=='dashboard'){ echo 'active'; }?>"><a href="index.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a> </li>
    
    <li class="submenu <?php if(in_array($page, ['members', 'members-entry', 'members-remove', 'members-update'])){ echo 'open'; } ?>"> 
      <a href="#"><i class="fas fa-users"></i> <span>Manage Members</span> <span class="label"><?php include 'dashboard-usercount.php';?> </span></a>
      <ul>
        <li class="<?php if($page=='members'){ echo 'active'; }?>"><a href="members.php">List All Members</a></li>
        <li class="<?php if($page=='members-entry'){ echo 'active'; }?>"><a href="member-entry.php">Member Entry Form</a></li>
        <li class="<?php if($page=='members-remove'){ echo 'active'; }?>"><a href="remove-member.php">Remove Member</a></li>
        <li class="<?php if($page=='members-update'){ echo 'active'; }?>"><a href="edit-member.php">Update Details</a></li>
      </ul>
    </li>

    <li class="submenu <?php if(in_array($page, ['list-equip', 'add-equip', 'remove-equip', 'update-equip'])){ echo 'open'; } ?>"> 
      <a href="#"><i class="fas fa-dumbbell"></i> <span>Gym Equipment</span> <span class="label"><?php include 'dashboard-equipcount.php';?> </span></a>
      <ul>
        <li class="<?php if($page=='list-equip'){ echo 'active'; }?>"><a href="equipment.php">List Equipment</a></li>
        <li class="<?php if($page=='add-equip'){ echo 'active'; }?>"><a href="equipment-entry.php">Add Equipment</a></li>
        <li class="<?php if($page=='remove-equip'){ echo 'active'; }?>"><a href="remove-equipment.php">Remove Equipment</a></li>
        <li class="<?php if($page=='update-equip'){ echo 'active'; }?>"><a href="edit-equipment.php">Update Details</a></li>
      </ul>
    </li>

    <li class="submenu <?php if($page=='attendance' || $page=='view-attendance'){ echo 'open'; }?>"> 
      <a href="#"><i class="fas fa-calendar-check"></i> <span>Attendance</span></a>
      <ul>
        <li class="<?php if($page=='attendance'){ echo 'active'; }?>"><a href="attendance.php">Check In/Out</a></li>
        <li class="<?php if($page=='view-attendance'){ echo 'active'; }?>"><a href="view-attendance.php">View History</a></li>
      </ul>
    </li>
    
    <li class="<?php if($page=='manage-customer-progress'){ echo 'active'; }?>"><a href="customer-progress.php"><i class="fas fa-chart-line"></i> <span>Customer Progress</span></a></li>
    <li class="<?php if($page=='member-status'){ echo 'active'; }?>"><a href="member-status.php"><i class="fas fa-id-badge"></i> <span>Member Status</span></a></li>
    <li class="<?php if($page=='payment'){ echo 'active'; }?>"><a href="payment.php"><i class="fas fa-credit-card"></i> <span>Payments</span></a></li>
    <li class="<?php if($page=='announcement'){ echo 'active'; }?>"><a href="announcement.php"><i class="fas fa-bullhorn"></i> <span>Announcements</span></a></li>
    <li class="<?php if($page=='staff-management'){ echo 'active'; }?>"><a href="staffs.php"><i class="fas fa-user-tie"></i> <span>Staff Management</span></a></li>
    
    <li class="submenu <?php if(in_array($page, ['chart', 'member-repo', 'c-p-r'])){ echo 'open'; } ?>"> 
      <a href="#"><i class="fas fa-file-contract"></i> <span>Reports</span></a>
      <ul>
        <li class="<?php if($page=='chart'){ echo 'active'; }?>"><a href="reports.php">Analytics</a></li>
        <li class="<?php if($page=='member-repo'){ echo 'active'; }?>"><a href="members-repo.php">Members Report</a></li>
        <li class="<?php if($page=='c-p-r'){ echo 'active'; }?>"><a href="progress-report.php">Progress Report</a></li>
      </ul>
    </li>
  </ul>
</div>