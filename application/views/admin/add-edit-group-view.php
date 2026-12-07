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
            </div>

            <div class="col-md-12 col-sm-12">
                <h4>&nbsp;</h4>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Member Name</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" value="<?php if (isset($groupData)) : ?><?php echo $groupData->name ?><?php endif ?>" name="name" class="form-control" required />
                            </div>
                        </div>
                    </div>
                    <?php if (isset($groupData)) : ?>
                        <div class="row">
                            <div class="col-md-3"><label for="">
                                    <h4>Old Image</h4>
                                </label></div>
                            <div class="col-md-9">
                                <div class="form-group">
                                    <img src="<?php echo base_url() ?>assets/front/group-image/<?php echo $groupData->image ?>" alt="" srcset="" width="200">
                                    <input type="hidden" name="txtOldImage" value="<?php echo $groupData->image ?>">
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Member Image</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="file" value="" name="imageFile" class="form-control" <?php if (!isset($groupData)) : ?>required<?php endif ?> />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>About</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <textarea name="about" class="form-control"><?php if (isset($groupData)) : ?><?php echo $groupData->about ?><?php endif ?></textarea>
                                <div id="countElement"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Member Type</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <select class="form-control" required name="memberType">
                                    <option value="" selected>Select Member Type</option>
                                    <?php foreach ($memberType as $list) : ?>
                                        <option value="<?php echo $list->id ?>" data-past="<?php echo stripos($list->group_name, 'past') !== false ? 1 : 0 ?>" <?php if (isset($groupData) && $list->id == $groupData->memberType) : ?>selected<?php endif ?>><?php echo $list->group_name ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="currentPositionRow" style="display: none;">
                        <div class="col-md-3"><label for="currentPosition">
                                <h4>What he/she is doing now</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" id="currentPosition" name="currentPosition" maxlength="255" class="form-control" placeholder="e.g. Postdoctoral Fellow, University of ..." value="<?php if (isset($groupData) && !empty($groupData->currentPosition)) : ?><?php echo html_escape($groupData->currentPosition) ?><?php endif ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Link 1</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" value="<?php if (isset($groupData)) : ?><?php echo $groupData->link1 ?><?php endif ?>" name="link1" class="form-control" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Link 2</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" value="<?php if (isset($groupData)) : ?><?php echo $groupData->link2 ?><?php endif ?>" name="link2" class="form-control" />
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-3">
                            <h4>&nbsp;</h4>
                        </div>
                        <div class="col-md-9">
                            <button class="btn btn-success" type="submit" name="btnSubmit" value="submit"><?php if (isset($groupData)) : ?>Update Data<?php else : ?>Submit<?php endif ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</section>
<script>
    // Show the "doing now" box only when a "Past ..." member type is selected
    (function() {
        var typeSelect = document.querySelector('select[name="memberType"]');
        var row = document.getElementById('currentPositionRow');
        if (!typeSelect || !row) return;
        var toggle = function() {
            var option = typeSelect.options[typeSelect.selectedIndex];
            row.style.display = option && option.getAttribute('data-past') === '1' ? '' : 'none';
        };
        typeSelect.addEventListener('change', toggle);
        toggle();
    })();
</script>
