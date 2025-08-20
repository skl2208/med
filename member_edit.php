<?php
include "include/header.php";
//include "include/config.php";
include "include/checkmember.php";

$username = $_SESSION["username"];
$sql = "SELECT * FROM user WHERE username='$username'";
$result = $conn->query($sql);
$url_image = "images/static_image/a_person.png";
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if ($row["picture_URL"] != "") {
        $url_image = $row["picture_URL"];
    }
}
?>
<style>
    .image-preview {
        width: 300px;
        height: 300px;
        border: 2px dashed #ddd;
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .image-preview img {
        max-width: 100%;
        max-height: 100%;
    }

    .preview-text {
        color: #999;
    }
</style>
<section class="rootnavigator mx-lg-5 mx-md-1 mx-0 p-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col"><a href="index.php">หน้าแรก</a>/แก้ไขข้อมูลสมาชิก</div>
        </div>
    </div>
</section>
<section class="logoutSection">
    <div class="container-fluid">
        <div class="row mx-lg-5 mx-md-1 mx-sm-0 mb-3 pb-3 template-4 shadow-sm">
            <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                <h3>แก้ไขข้อมูลสมาชิก</h3>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                <?php echo ($_SESSION["username"] == "admin" || $_SESSION["username"] == "dev") ? "<button class=\"btn-green\" onclick=\"window.location.href='administrator/index.php'\">ระบบบริหารจัดการเวปไซต์ (CMS)</button>" : "" ?>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 mt-3 text-center">
                <img src="<?php echo $url_image ?>" id="imageprofile" style="height:250px;width:auto"><br><br>
                <button type="button" class="btn btn-green" data-bs-toggle="modal" data-bs-target="#openBrowsePicture"><img src="images/icon_album.png" style="width: 32px;" title="เลือกภาพ"> เลือกภาพ</button>
                <br><br>
                <button type="button" class="btn btn-red"><img src="images/icon_delete.png" style="width: 32px;" title="ลบภาพ"> ลบภาพ</button>
            </div>
            <div class="col-lg-8 col-md-8 col-sm-12 mt-3">
                <h5>Username <?php echo $row["username"] ?></h5>
                <hr>
                <form name="form1" id="form1" method="POST">
                    <div class="row">
                        <div class="col-4 mb-1"><label for=titlename>คำนำหน้า</label></div>
                        <div class="col-8 mb-1">
                            <select name="titlename" id="titlename">
                                <?php
                                $sql = "SELECT titlename from titlename ORDER BY seq";
                                $result2 = $conn->query($sql);
                                ?>
                                <option value="" selected>กรุณาใส่คำนำหน้า</option>
                                <?php
                                if ($result2 && $result2->num_rows > 0) {
                                    while ($row2 = $result2->fetch_assoc()) {
                                        echo "<option value=\"{$row2["titlename"]}\"" . (($row2["titlename"] == $row["titlename"]) ? "selected" : "") . ">{$row2["titlename"]}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-4 mb-1">ชื่อ</div>
                        <div class="col-8 mb-1"><input type="text" name="name" id="name" value="<?php echo $row["name"] ?>"></div>
                        <div class="col-4 mb-1">นามสกุล</div>
                        <div class="col-8 mb-1"><input type="text" name="surname" id="surname" value="<?php echo $row["surname"] ?>"></div>
                        <div class="col-4 mb-1">email</div>
                        <div class="col-8 mb-1"><input type="text" name="email" id="email" value="<?php echo $row["email"] ?>" placeholder="email"></div>
                        <div class="col-4 mb-1">เบอร์โทร</div>
                        <div class="col-8 mb-1"><input type="text" name="telephone" id="telephone" value="<?php echo $row["telephone"] ?>" placeholder="ถ้าระบุมากว่า 1 เบอร์ให้คั่นด้วย ,"></div>
                        <div class="col-12 text-center mt-2">
                            <input type="hidden" name="username1" id="username1" value="<?php echo $row["username"] ?>">
                            <button class="btn-green btn-fitcontent" type="button" onclick="manage_member.savedata(document.forms.form1);">บันทึกการเปลี่ยนแปลง</button>
                            <button class="btn-cancel btn-fitcontent" type="button" onclick="window.location.href='member.php';">ยกเลิก</button>
                        </div>
                    </div>
                </form>
                <br><br>
                <form name="form2" id="form2" method="POST">
                    <h5>เปลี่ยนรหัสผ่าน</h5>
                    <hr>
                    <div class="row">
                        <div class="col-12 mb-1">
                            <h5>เปลี่ยนรหัสผ่าน</h5>
                        </div>
                        <div class="col-4 mb-1">รหัสผ่านเดิม</div>
                        <div class="col-8 mb-1"><input type="password" name="oldpassword" id="oldpassword"></div>
                        <div class="col-4 mb-1">รหัสผ่านใหม่</div>
                        <div class="col-8 mb-1"><input type="password" name="newpassword1" id="newpassword1"></div>
                        <div class="col-4 mb-1">ยืนยันรหัสอีกครั้ง</div>
                        <div class="col-8 mb-1"><input type="password" name="newpassword2" id="newpassword2"></div>
                        <div class="col-12 text-center mt-2">
                            <input type="hidden" name="id" id="id" value="<?php echo $row["id"] ?>">
                            <input type="hidden" name="username" id="username" value="<?php echo $row["username"] ?>">
                            <button class="btn-green btn-fitcontent" type="button" onclick="manage_member.savepassword(document.forms.form2);">เปลี่ยนรหัสผ่าน</button>
                            <button class="btn-cancel btn-fitcontent" type="button" onclick="window.location.href='member.php';">ยกเลิก</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- Modal Screen for browsing pictures -->
<div class="modal fade" tabindex="-1" role="dialog" id="openBrowsePicture" aria-labelledby="openBrowsePictureLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">เรียกดูภาพ</h5>
                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button> -->
            </div>
            <div class="modal-body">
                <div>ให้เลือกภาพ โดย</div>
                <ul>
                    <li>กดปุ่ม Choose File หรือปุ่ม เลือกภาพ</li>
                    <li>เลือกภาพจากในเครื่องตามที่ต้องการ</li>
                    <li>เมื่อเลือกภาพที่ถูกใจได้แล้ว ให้กดปุ่ม อัปโหลด เพื่อให้ภาพเปลี่ยนแปลง</li>
                </ul>
                <p>
                <form action="" method="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">เลือกภาพ</label>
                        <div class="input-group">
                            <input type="file" class="form-control" id="inputFile" name="inputFile" accept="image/*" required
                                onchange="updateFileName()">
                            <label class="input-group-text" for="inputFile">เลือกภาพ</label>
                        </div>
                    </div>
                    <div class="image-preview" id="imagePreview">
                        <span class="preview-text">ยังไม่ได้เลือกภาพ</span>
                    </div>
                    <!-- <button type="submit" class="btn btn-primary">อัปโหลด</button> -->
                    <button type="button" class="btn btn-primary" onclick="getCroppedImage()">ครอบตัด</button>
                    <button type="button" class="btn btn-primary" onclick="prepareUpload()">อัปโหลด</button>
                    <input type="hidden" id="id" name="id" value="<?php echo $row["id"] ?>">
                    <input type="hidden" id="newfilename" name="newfilename" value="<?php echo 'profileid' . $row["id"] ?>">
                </form>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal Screen -->


<div id="showToast"></div>
<script>
    const imageInput = document.getElementById('inputFile');
    const imagePreview = document.getElementById('imagePreview');
    const previewText = imagePreview.querySelector('.preview-text');
    let cropper;

    imageInput.addEventListener('change', function() {
        const file = this.files[0];

        if (file) {
            const reader = new FileReader();

            previewText.style.display = "none";

            reader.addEventListener('load', function() {
                let img = imagePreview.querySelector('img');
                if (!img) {
                    img = document.createElement('img');
                    imagePreview.appendChild(img);
                }
                img.src = this.result;
            });

            reader.readAsDataURL(file);
        } else {
            previewText.style.display = "block";
            const img = imagePreview.querySelector('img');
            if (img) {
                img.remove();
            }
        }
    });

    imageInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const image = document.createElement('img');
                image.src = e.target.result;
                imagePreview.innerHTML = ''; // Clear previous content
                imagePreview.appendChild(image);
                previewText.style.display = "none";

                // Initialize Cropper.js
                if (cropper) {
                    cropper.destroy();
                }
                cropper = new Cropper(image, {
                    aspectRatio: 1, // กำหนดอัตราส่วนภาพ (ถ้าต้องการ)
                    viewMode: 1, //  allow moving the canvas to make sure the cropped area is always visible within the container
                    // other options as needed
                });
            };
            reader.readAsDataURL(file);
        } else {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            imagePreview.innerHTML = '<span class="preview-text">ยังไม่ได้เลือกภาพ</span>';
        }
    });
    function prepareUpload() {
        const formData = new FormData();
        if (!imageInput.croppedData) {
            showToast('กรุณาครอบตัดรูปภาพก่อนทำการอัปโหลด', 'error');
            return;
        }

        const croppedDataURL = imageInput.croppedData;
        const mimeType = croppedDataURL.substring("data:".length, croppedDataURL.indexOf(";base64")); // เช่น "image/png"
        let fileExtension = mimeType.split('/')[1];
        if (fileExtension === 'jpeg') {
            fileExtension = 'jpg';
        }

        // แปลง data URL เป็น Blob
        const byteString = atob(croppedDataURL.split(',')[1]);
        const arrayBuffer = new ArrayBuffer(byteString.length);
        const uint8Array = new Uint8Array(arrayBuffer);
        for (let i = 0; i < byteString.length; i++) {
            uint8Array[i] = byteString.charCodeAt(i);
        }
        const blob = new Blob([arrayBuffer], {
            type: mimeType
        });

        const modalForm = document.querySelector('#openBrowsePicture form');
        const userId = modalForm.querySelector('input[name="id"]').value;
        const baseFilename = modalForm.querySelector('input[name="newfilename"]').value;
        const filenameForBlob = baseFilename + '.' + fileExtension;

        formData.append('inputFile', blob, filenameForBlob);
        formData.append('id', userId);
        formData.append('newfilename', baseFilename);

        // อัปโหลดรูปภาพ
        fetch('ws/upload_image.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "OK" && data.url) {
                    const mainProfileImage = document.querySelector('section.logoutSection .col-lg-4.text-center img');
                    if (mainProfileImage) {
                        mainProfileImage.src = data.url + '?' + new Date().getTime(); // เพิ่ม timestamp เพื่อ Rerender
                    }
                    showToast('อัปโหลดรูปภาพสำเร็จ');
                    $('#openBrowsePicture').modal('hide');
                    imageInput.croppedData = null;
                } else {
                    showToast('อัปโหลดรูปภาพไม่สำเร็จ: ' + (data.detail || data.status || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Error uploading image:', error);
                showToast('เกิดข้อผิดพลาดในการอัปโหลด: ' + error.message, 'error');
            });
    }

    function getCroppedImage() {
        if (cropper) {
            const croppedCanvas = cropper.getCroppedCanvas({
                width: 300, // ขนาดที่ต้องการหลังครอบตัด
                height: 300,
            });
            if (croppedCanvas) {
                const croppedImage = croppedCanvas.toDataURL(); // Get data URL
                //const img = imagePreview.querySelector('img');
                //console.log(croppedImage);
                //img.src = croppedImage;
                cropper.replace(croppedImage);
                imageInput.croppedData = croppedImage; // เก็บข้อมูลภาพที่ครอบตัดไว้ชั่วคราว

                // เตรียมข้อมูลสำหรับอัปโหลด
                const croppedDataURL = croppedCanvas.toDataURL(); // Get data URL
                cropper.replace(croppedDataURL); // อัปเดตภาพใน Cropper UI
                imageInput.croppedData = croppedDataURL; // เก็บข้อมูลภาพที่ครอบตัดไว้สำหรับปุ่มอัปโหลด
                console.log("Cropped data stored:", imageInput.croppedData);
                showToast('ครอบตัดรูปภาพแล้ว กรุณากดปุ่มอัปโหลด', 'info');
            }
        }
    }

    function updateFileName() {
        const input = document.getElementById('imageInput');
        const fileInfo = document.getElementById('fileInfo');
        var newfilename = document.getElementById("newfilename");

        if (input.files.length > 0) {
            fileInfo.textContent = 'เลือกแล้ว: ' + input.files[0].name +
                ' (' + (input.files[0].size / 1024).toFixed(2) + ' KB)';
        } else {
            fileInfo.textContent = 'ยังไม่ได้เลือกไฟล์';
        }
    }
    
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
<?php
include "include/footer.php";
?>