<style>
    .order-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 12px;
        border-bottom: 1px solid #e5e5e5;
        background: #fff;
        cursor: move;
    }

    .order-item:last-child {
        border-bottom: 0;
    }

    .order-item-ghost {
        background: #d9f1fb;
    }

    .order-item-handle {
        color: #999;
    }

    .order-item-number {
        width: 28px;
        text-align: right;
        color: #777;
    }

    .order-item-name {
        flex: 1 1 auto;
        min-width: 0;
    }

    .order-item img {
        width: 40px;
        height: 40px;
        object-fit: cover;
    }
</style>
<section id="mainBody">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb" style="background-color: #006393;font-family: 'Kodchasan', sans-serif;color:#FFFFFF;">
                    <li><a href="<?php echo base_url() ?>dashboard.html" style="color:#FFFFFF;">DASHBOARD</a></li>
                    <li><a href="<?php echo base_url() ?>manage-group.html" style="color:#FFFFFF;">GROUP MANAGEMENT</a></li>
                    <li><?php echo $pageName ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section id="mainBody">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <?php if ($this->session->flashdata('error_message')) : ?>
                    <h4 class="alert alert-warning"><?php echo $this->session->flashdata('error_message') ?></h4>
                <?php elseif ($this->session->flashdata('success_message')) : ?>
                    <h4 class="alert alert-success"><?php echo $this->session->flashdata('success_message') ?></h4>
                <?php endif ?>
                <?php if (!$hasColumn) : ?>
                    <h4 class="alert alert-danger">The order cannot be saved yet: add the column with <code>ALTER TABLE ju_group ADD COLUMN sortOrder INT NOT NULL DEFAULT 0</code></h4>
                <?php endif ?>
            </div>

            <div class="col-md-12 col-sm-12">
                <?php if (count($sections)) : ?>
                    <form action="" method="post">
                        <p>Drag a member, or use the arrows, to set the order shown on the website. The order is saved only when you press Save Order.</p>
                        <?php foreach ($sections as $section) : ?>
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title"><?php echo html_escape($section['type']->group_name) ?></h3>
                                </div>
                                <ul class="order-list">
                                    <?php foreach ($section['members'] as $member) : ?>
                                        <li class="order-item">
                                            <i class="fa fa-bars order-item-handle"></i>
                                            <span class="order-item-number"></span>
                                            <img src="<?php echo base_url() ?>assets/front/group-image/<?php echo html_escape($member->image) ?>" alt="" />
                                            <span class="order-item-name">
                                                <?php echo html_escape($member->name) ?>
                                                <?php if (!$member->publisher) : ?><span class="label label-default">Un-Published</span><?php endif ?>
                                            </span>
                                            <button type="button" class="btn btn-default btn-sm order-item-up" aria-label="Move up"><i class="fa fa-arrow-up"></i></button>
                                            <button type="button" class="btn btn-default btn-sm order-item-down" aria-label="Move down"><i class="fa fa-arrow-down"></i></button>
                                            <input type="hidden" name="order[<?php echo (int) $section['type']->id ?>][]" value="<?php echo (int) $member->id ?>" />
                                        </li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        <?php endforeach ?>
                        <button type="submit" name="btnSubmit" value="submit" class="btn btn-info" <?php if (!$hasColumn) : ?>disabled<?php endif ?>>Save Order</button>
                        <a class="btn btn-default" href="<?php echo base_url() ?>manage-group.html">Back</a>
                    </form>
                    <h4>&nbsp;</h4>
                <?php else : ?>
                    <h4 class="alert alert-info">No Group Member Found</h4>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
    // The hidden inputs are submitted in page order, so moving a row is all it takes to change the saved order
    (function() {
        var lists = document.querySelectorAll('.order-list');
        var renumber = function(list) {
            var numbers = list.querySelectorAll('.order-item-number');
            for (var i = 0; i < numbers.length; i++) {
                numbers[i].textContent = (i + 1) + '.';
            }
        };
        for (var i = 0; i < lists.length; i++) {
            (function(list) {
                renumber(list);
                list.addEventListener('click', function(event) {
                    var button = event.target.closest('.order-item-up, .order-item-down');
                    if (!button) return;
                    var item = button.closest('.order-item');
                    if (button.classList.contains('order-item-up')) {
                        if (item.previousElementSibling) list.insertBefore(item, item.previousElementSibling);
                    } else if (item.nextElementSibling) {
                        list.insertBefore(item.nextElementSibling, item);
                    }
                    renumber(list);
                });
                // Dragging needs the Sortable library; the arrows keep working without it
                if (window.Sortable) {
                    Sortable.create(list, {
                        animation: 150,
                        ghostClass: 'order-item-ghost',
                        filter: 'button',
                        preventOnFilter: false,
                        onEnd: function() {
                            renumber(list);
                        }
                    });
                }
            })(lists[i]);
        }
    })();
</script>
