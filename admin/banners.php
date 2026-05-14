<?php 
$pageTitle = "Banner";
include("layout.php"); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "cakeouflage");

if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}

// 🔥 HANDLE FORM
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'] ?? '';
    $subtitle = $_POST['subtitle'] ?? '';
    $cta_label = $_POST['cta_label'] ?? '';
    $cta_url = $_POST['cta_url'] ?? '';

    $videoPath = null;

    // 🔥 FILE UPLOAD
    if (!empty($_FILES['video']['name'])) {

        $fileName = time() . "_" . $_FILES['video']['name'];
        $uploadPath = "../public/uploads/" . $fileName;

        if (move_uploaded_file($_FILES['video']['tmp_name'], $uploadPath)) {
            $videoPath = "/uploads/" . $fileName;
        }
    }

    // 🔥 FINAL QUERY (ONE QUERY ONLY)
    if ($videoPath) {
        $sql = "UPDATE banners SET 
            title = '$title',
            subtitle = '$subtitle',
            cta_label = '$cta_label',
            cta_url = '$cta_url',
            image_url = '$videoPath'
            WHERE id = 1";
    } else {
        $sql = "UPDATE banners SET 
            title = '$title',
            subtitle = '$subtitle',
            cta_label = '$cta_label',
            cta_url = '$cta_url'
            WHERE id = 1";
    }

    if ($conn->query($sql)) {
        echo "<script>alert('Banner Updated Successfully');</script>";
    } else {
        echo "DB Error: " . $conn->error;
    }
}
?>

<style>
    .banner-manager {
        max-width: 980px;
        margin: 0;
    }

    .banner-heading {
        margin: 0 0 18px;
        font-family: 'DM Serif Display', Georgia, serif;
        font-weight: 400;
        color: #80001F;
        font-size: clamp(1.55rem, 2.6vw, 2rem);
    }

    .banner-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 18px;
    }

    .banner-panel {
        background: #fff;
        border: 1px solid rgba(128, 0, 31, 0.12);
        border-radius: 20px;
        box-shadow: 0 14px 28px rgba(68, 16, 34, 0.08);
        padding: 18px;
    }

    .banner-panel__title {
        margin: 0 0 14px;
        color: #80001F;
        font-weight: 600;
        font-size: 0.96rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .banner-fields {
        display: grid;
        gap: 12px;
    }

    .banner-field {
        background: #fff8fa;
        border: 1px solid rgba(128, 0, 31, 0.11);
        border-radius: 14px;
        padding: 11px;
    }

    .banner-field label {
        display: block;
        margin-bottom: 6px;
        color: #6b4d59;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.02em;
    }

    .banner-input {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 11px;
        border: 1px solid rgba(128, 0, 31, 0.18);
        border-radius: 10px;
        font: inherit;
        background: #fff;
        color: #3f2d34;
    }

    .banner-input:focus {
        outline: none;
        border-color: #80001F;
        box-shadow: 0 0 0 3px rgba(128, 0, 31, 0.12);
    }

    .banner-file-note {
        margin-top: 7px;
        color: #8a7480;
        font-size: 0.76rem;
    }

    .banner-preview {
        border-radius: 14px;
        border: 1px solid rgba(128, 0, 31, 0.15);
        background: linear-gradient(145deg, #fff4f6, #f8d8de);
        min-height: 230px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .banner-preview__placeholder {
        text-align: center;
        color: #7b5c69;
        font-size: 0.84rem;
        padding: 0 16px;
        line-height: 1.5;
    }

    .banner-preview video,
    .banner-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }

    .banner-actions {
        margin-top: 14px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .banner-btn {
        border: none;
        cursor: pointer;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 0.79rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        transition: transform 160ms ease, background 160ms ease, box-shadow 160ms ease;
    }

    .banner-btn--edit {
        background: #80001F;
        color: #fff;
        box-shadow: 0 10px 20px rgba(128, 0, 31, 0.22);
    }

    .banner-btn--edit:hover {
        background: #600017;
        transform: translateY(-1px);
    }

    .banner-btn--delete {
        background: #fee2e2;
        color: #9f1239;
    }

    .banner-btn--delete:hover {
        background: #fecaca;
        transform: translateY(-1px);
    }

    @media (max-width: 900px) {
        .banner-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="banner-manager">
    <h1 class="banner-heading">Home Hero Banner</h1>

    <form method="POST" enctype="multipart/form-data">
        <div class="banner-grid">
            <section class="banner-panel" aria-label="Banner details">
                <h2 class="banner-panel__title">Banner Details</h2>

                <div class="banner-fields">
                    <div class="banner-field">
                        <label for="banner_title">Title</label>
                        <input id="banner_title" class="banner-input" type="text" name="title">
                    </div>

                    <div class="banner-field">
                        <label for="banner_subtitle">Subtitle</label>
                        <input id="banner_subtitle" class="banner-input" type="text" name="subtitle">
                    </div>
<!--
                    <div class="banner-field">
                        <label for="banner_cta_label">Button Text</label>
                        <input id="banner_cta_label" class="banner-input" type="text" name="cta_label">
                    </div>

                    <div class="banner-field">
                        <label for="banner_cta_url">Button Link</label>
                        <input id="banner_cta_url" class="banner-input" type="text" name="cta_url">
                    </div>
                    -->
                </div>
            </section>

            <aside class="banner-panel" aria-label="Upload management">
                <h2 class="banner-panel__title">Upload Management</h2>

                <div class="banner-field">
                    <label for="banner_video">Upload Video</label>
                    <input id="banner_video" class="banner-input" type="file" name="video" accept="video/*,image/*">
                    <p class="banner-file-note">Preview appears here before saving.</p>
                </div>

                <div class="banner-preview" id="bannerPreviewWrap">
                    <div class="banner-preview__placeholder" id="bannerPreviewPlaceholder">No file selected yet.<br>Select an image or video to preview.</div>
                    <video id="bannerVideoPreview" controls muted playsinline></video>
                    <img id="bannerImagePreview" alt="Selected banner preview">
                </div>

                <div class="banner-actions">
                    <button type="submit" class="banner-btn banner-btn--edit">Update Banner</button>
                    <button type="reset" class="banner-btn banner-btn--delete" id="clearBannerPreview">Clear</button>
                </div>
            </aside>
        </div>
    </form>
</div>

<script>
    const bannerFileInput = document.getElementById('banner_video');
    const bannerVideoPreview = document.getElementById('bannerVideoPreview');
    const bannerImagePreview = document.getElementById('bannerImagePreview');
    const bannerPreviewPlaceholder = document.getElementById('bannerPreviewPlaceholder');
    const clearBannerPreview = document.getElementById('clearBannerPreview');

    function resetBannerPreview() {
        bannerVideoPreview.pause();
        bannerVideoPreview.removeAttribute('src');
        bannerVideoPreview.style.display = 'none';
        bannerImagePreview.removeAttribute('src');
        bannerImagePreview.style.display = 'none';
        bannerPreviewPlaceholder.style.display = 'block';
    }

    bannerFileInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) {
            resetBannerPreview();
            return;
        }

        const objectUrl = URL.createObjectURL(file);
        bannerPreviewPlaceholder.style.display = 'none';

        if (file.type.startsWith('video/')) {
            bannerImagePreview.style.display = 'none';
            bannerImagePreview.removeAttribute('src');
            bannerVideoPreview.src = objectUrl;
            bannerVideoPreview.style.display = 'block';
        } else if (file.type.startsWith('image/')) {
            bannerVideoPreview.pause();
            bannerVideoPreview.removeAttribute('src');
            bannerVideoPreview.style.display = 'none';
            bannerImagePreview.src = objectUrl;
            bannerImagePreview.style.display = 'block';
        } else {
            resetBannerPreview();
        }
    });

    clearBannerPreview.addEventListener('click', function () {
        setTimeout(resetBannerPreview, 0);
    });
</script>

</div>
</div>

</body>
</html>