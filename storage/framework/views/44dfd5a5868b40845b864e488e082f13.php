<?php $__env->startSection('title', 'Manage Organizations'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Manage Organizations</h3>
    <a href="<?php echo e(route('organizations.create')); ?>" class="btn btn-primary">+ Create Organization</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('organizations.index')); ?>" class="row g-2">
            <div class="col-sm-8">
                <input type="text" name="search" value="<?php echo e($search); ?>" class="form-control"
                       placeholder="Search by organization name...">
            </div>
            <div class="col-sm-4">
                <button type="submit" class="btn btn-outline-secondary w-100">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($organization->id); ?></td>
                        <td><?php echo e($organization->name); ?></td>
                        <td><?php echo e($organization->email ?? '—'); ?></td>
                        <td><?php echo e($organization->phone ?? '—'); ?></td>
                        <td><?php echo e($organization->address ?? '—'); ?></td>
                        <td class="text-end">
                            <a href="<?php echo e(route('organizations.edit', $organization)); ?>"
                               class="btn btn-sm btn-outline-primary">Edit</a>

                            <form action="<?php echo e(route('organizations.destroy', $organization)); ?>"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this organization?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No organizations found. Click "Create Organization" to add one.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($organizations->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shubh\manage_organization-app\resources\views/organizations/index.blade.php ENDPATH**/ ?>