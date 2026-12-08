<section id="mainBody">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb" style="background-color: #006393;font-family: 'Kodchasan', sans-serif;color:#FFFFFF;">
                    <li><a href="<?php echo base_url() ?>dashboard.html" style="color:#FFFFFF;">DASHBOARD</a></li>
                    <li><a href="<?php echo base_url() ?>manage-lab.html" style="color:#FFFFFF;">LAB MANAGEMENT</a></li>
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
                                <h4>Machine Name</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" value="<?php if (isset($machineData)) : ?><?php echo html_escape($machineData->title) ?><?php endif ?>" name="txtTitle" class="form-control" placeholder="e.g. Triaxial Compression Apparatus (the section letter is added automatically)" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Display Order</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="number" min="1" value="<?php echo isset($machineData) ? (int) $machineData->sortOrder : (int) $nextOrder ?>" name="txtOrder" class="form-control" style="max-width:120px;" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Description and Specifications</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <textarea id="editor" name="txtContent"><?php if (isset($machineData)) : ?><?php echo html_escape($machineData->content) ?><?php endif ?></textarea>
                            </div>
                        </div>
                    </div>

                    <?php if (isset($machineData) && count($machineData->images) > 0) : ?>
                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Current Images</h4>
                            </label></div>
                        <div class="col-md-9">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Caption</th>
                                        <th style="width:90px;">Order</th>
                                        <th style="width:90px;">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($machineData->images as $image) : ?>
                                    <tr>
                                        <td><img src="<?php echo base_url() . Lab_model::IMAGE_DIR . html_escape($image->image) ?>" alt="" style="max-height:90px;max-width:160px;"></td>
                                        <td><input type="text" name="existingCaption[<?php echo $image->id ?>]" value="<?php echo html_escape($image->caption) ?>" class="form-control" placeholder="Caption" /></td>
                                        <td><input type="number" name="existingOrder[<?php echo $image->id ?>]" value="<?php echo (int) $image->sortOrder ?>" class="form-control" /></td>
                                        <td><label><input type="checkbox" name="removeImage[]" value="<?php echo $image->id ?>"> Remove</label></td>
                                    </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif ?>

                    <div class="row">
                        <div class="col-md-3"><label for="">
                                <h4>Add Images</h4>
                            </label></div>
                        <div class="col-md-9">
                            <div id="newImages">
                                <div class="row new-image-row" style="margin-bottom:10px;">
                                    <div class="col-md-5"><input type="file" name="newImage[]" accept="image/png,image/jpeg,image/gif" class="form-control" /></div>
                                    <div class="col-md-7"><input type="text" name="newCaption[]" class="form-control" placeholder="Caption" /></div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-default btn-sm" id="addImageRow">+ Add another image</button>
                            <p class="help-block">JPG, PNG or GIF. To replace an image, tick "Remove" on the old one and add the new one here.</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <h4>&nbsp;</h4>
                        </div>
                        <div class="col-md-9">
                            <button class="btn btn-success" type="submit" name="btnSubmit" value="submit"><?php if (isset($machineData)) : ?>Update Data<?php else : ?>Submit<?php endif ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<script>
    document.getElementById('addImageRow').addEventListener('click', function() {
        var rows = document.getElementById('newImages');
        var row = rows.querySelector('.new-image-row').cloneNode(true);
        row.querySelectorAll('input').forEach(function(input) {
            input.value = '';
        });
        rows.appendChild(row);
    });
</script>
