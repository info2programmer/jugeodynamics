<section id="mainBody">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb" style="background-color: #006393;font-family: 'Kodchasan', sans-serif;color:#FFFFFF;">
                    <li><a href="<?php echo base_url() ?>dashboard.html" style="color:#FFFFFF;">Dashboard</a></li>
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
                <h4>Page title and introduction</h4>
                <form action="" method="post">
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Page Title</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" value="<?php echo html_escape($labPage->title) ?>" name="txtTitle" class="form-control" placeholder="Enter Lab Page Title" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Introduction</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <textarea id="editor" name="txtContent"><?php echo html_escape($labPage->intro) ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <h4>&nbsp;</h4>
                        </div>
                        <div class="col-md-9">
                            <button class="btn btn-success" type="submit" name="btnSubmit" value="intro">Update Intro</button>
                        </div>
                    </div>
                </form>
                <hr>
            </div>

            <div class="col-md-12 col-sm-12">
                <h4>Machines</h4>
                <a class="btn btn-info" href="<?php echo base_url() ?>create-lab.html">ADD MACHINE</a>
                <h4>&nbsp;</h4>
                <table class="table table-striped table-bordered" style="width:100%;">
                    <thead>
                        <tr>
                            <th style="background-color: #70d3f7;">Section</th>
                            <th style="background-color: #70d3f7;">Machine</th>
                            <th style="background-color: #70d3f7;">Images</th>
                            <th style="background-color: #70d3f7;">Order</th>
                            <th style="background-color: #70d3f7;">Created / Modified</th>
                            <th style="background-color: #70d3f7;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $published = 0 ?>
                        <?php foreach ($machineList as $list) : ?>
                        <tr>
                            <td><?php echo $list->publisher ? $this->lab_model->section_letter($published++) : '-' ?></td>
                            <td><?php echo html_escape($list->title) ?></td>
                            <td>
                                <?php foreach ($list->images as $image) : ?>
                                <img src="<?php echo base_url() . Lab_model::IMAGE_DIR . html_escape($image->image) ?>" alt="" style="height:50px;margin:0 4px 4px 0;">
                                <?php endforeach ?>
                            </td>
                            <td><?php echo (int) $list->sortOrder ?></td>
                            <td><?php echo html_escape($list->created) ?></td>
                            <td>
                                <a class="btn btn-danger btn-sm" href="<?php echo base_url() ?>admin/lab_managment/deleteLab/<?php echo $list->id ?>/" onclick="return confirm('Are you want to delete this Machine and its images?')">Delete</a>
                                <a class="btn btn-primary btn-sm" href="<?php echo base_url() ?>admin/lab_managment/editLab/<?php echo $list->id ?>">Edit</a>
                                <a class="btn btn-warning btn-sm" href="<?php echo base_url() ?>admin/lab_managment/changeLabStatus/<?php echo $list->id ?>/<?php if ($list->publisher) : ?>0<?php else : ?>1<?php endif ?>"><?php if ($list->publisher) : ?>Un-Publish Now<?php else : ?>Publish Now<?php endif ?> </a>
                            </td>
                        </tr>
                        <?php endforeach ?>
                        <?php if (count($machineList) == 0) : ?>
                        <tr>
                            <td colspan="6">No machine added yet.</td>
                        </tr>
                        <?php endif ?>
                    </tbody>
                </table>
                <p>Machines appear on the Lab page in the "Order" sequence (smallest first). The section letters A, B, C... are given automatically.</p>
            </div>
        </div>
    </div>
</section>
