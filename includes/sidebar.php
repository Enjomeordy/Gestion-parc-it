<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-header">
        <h3><i class='bx bxs-server'></i> Gestion Parc</h3>
    </div>
    <div class="sidebar-user">
        <i class='bx bx-user-circle'></i>
        <div>
            <strong><?php echo htmlspecialchars($_SESSION['nom'] ?? ''); ?></strong><br>
            <small><?php echo ucfirst($_SESSION['role'] ?? ''); ?></small>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>/index.php"><i class='bx bxs-dashboard'></i> Dashboard</a>
        </li>
        
        <?php if(isAdmin()): ?>
            <li class="menu-title">Gestion Système</li>
            <li class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/admin/users.php"><i class='bx bxs-user-detail'></i> Utilisateurs</a>
            </li>
        <?php endif; ?>
        
        <?php if(isIT()): ?>
            <li class="menu-title">Gestion Matériel</li>
            <li class="<?php echo $current_page == 'materiel.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/it/materiel.php"><i class='bx bxs-devices'></i> Parc Matériel</a>
            </li>
            <li class="<?php echo $current_page == 'demandes.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/it/demandes.php"><i class='bx bxs-file-plus'></i> Demandes</a>
            </li>
            <li class="<?php echo $current_page == 'pannes.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/it/pannes.php"><i class='bx bxs-wrench'></i> Pannes</a>
            </li>
            <li class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/reports.php"><i class='bx bxs-report'></i> Rapports</a>
            </li>
        <?php endif; ?>
        
        <?php if(isEmploye() && !isAdmin() && $_SESSION['role'] == 'employe'): ?>
            <li class="menu-title">Mes Actions</li>
            <li class="<?php echo $current_page == 'demander_materiel.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/employe/demander_materiel.php"><i class='bx bxs-shopping-bag-alt'></i> Demander Matériel</a>
            </li>
            <li class="<?php echo $current_page == 'declarer_panne.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/employe/declarer_panne.php"><i class='bx bxs-error-alt'></i> Déclarer Panne</a>
            </li>
            <li class="<?php echo $current_page == 'mes_demandes.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/employe/mes_demandes.php"><i class='bx bxs-list-ul'></i> Mes Demandes</a>
            </li>
        <?php endif; ?>
    </ul>
    <div class="sidebar-footer">
        <a href="<?php echo BASE_URL; ?>/logout.php"><i class='bx bx-log-out'></i> Déconnexion</a>
    </div>
</div>