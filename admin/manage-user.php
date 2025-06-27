<?php 
 include 'partials/header.php'
?>
<section class="dashboard">
    <div class="container dashboard__container">
        <button id="show__sidebar-btn" class="sidebar__toggle"><i class="fas fa-arrow-left"></i>
</button>
         <button id="hide__sidebar-btn" class="sidebar__toggle"><i class="fas fa-arrow-right"></i>
</button>
        <aside>
            <ul>
                <li>
                    <a href="addposts.html">
                        <i class="fas fa-pencil-alt"></i>
                        <h5>Add Post</h5>
                    </a>
                </li>
                <li>
                    <a href="dashboard.html">
                        <i class="fas fa-list"></i>
                        <h5>Manage Users</h5>
                    </a>
                </li>
                <li>
                    <a href="dashboard.html">
                        <i class="fas fa-user-plus"></i>
                        <h5>Add Users</h5>
                    </a>
                </li>
                <li>
                    <a href="dashboard.html">
                        <i class="fas fa-folder-plus"></i>
                        <h5>Add Category</h5>
                    </a>
                </li>
                <li>
                    <a href="dashboard.html" class="active">
                        <i class="fas fa-folder-open"></i>
                        <h5>Manage Category</h5>
                    </a>
                </li>
            </ul>
        </aside>
        <main>
            <h2>Manage Categories</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Edit</th>
                        <th>Delete</th>
                        <th>Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Kingsley Ugwu</td>
                        <td>Kings</td>
                        <td><a href="edit-user.html" class="btn sm">Edit</a></td>
                        <td><a href="edit-user.html" class="btn sm danger">Delete</a></td>
                         <td>Yes</td>
                    </tr>
                     <tr>
                        <td>Chisom Obetta</td>
                        <td>Bella</td>
                        <td><a href="edit-user.html" class="btn sm">Edit</a></td>
                        <td><a href="editcategory.html" class="btn sm danger">Delete</a></td>
                         <td>Yes</td>
                    </tr>
                     <tr>
                        <td>Emmanuella Oyiridiya</td>
                        <td>Nne</td>
                        <td><a href="edit-post.html" class="btn sm">Edit</a></td>
                        <td><a href="editcategory.html" class="btn sm danger">Delete</a></td>
                         <td>Yes</td>
                    </tr>
                </tbody>
            </table>
        </main>
    </div>
</section>




     <?php 
 include '../partials/header.php'
?>
