<?php
session_start();

include "include/header.php";
// include "include/config.php";
include "include/updatecounter.php";
?>
<section class="shadow-sm">
    <?php
    $sql = "SELECT image_link,url,topic FROM carousel WHERE status='Y' ORDER BY seq";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $i = 0;
    ?>
        <div id="carouselBanner" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php
                $num = $result->num_rows;
                $j = 0;
                while ($j < $num) {
                    if ($j == 0) {
                        echo "<button type=\"button\" data-bs-target=\"#carouselBanner\" data-bs-slide-to=\"" . $j . "\" class=\"active\" aria-current=\"true\" aria-label=\"Slide " . ($j + 1) . "\"></button>";
                    } else {
                        echo "<button type=\"button\" data-bs-target=\"#carouselBanner\" data-bs-slide-to=\"" . $j . "\" aria-label=\"Slide " . ($j + 1) . "\"></button>";
                    }
                    $j++;
                }
                ?>
            </div>
            <div class="carousel-inner">
                <?php
                while ($row_carousel = $result->fetch_assoc()) {
                    echo "<div class=\"carousel-item " . ($i == 0 ? "active" : "") . "\">";
                    echo "<a href=\"" . $row_carousel["url"] . "\" title=\"" . $row_carousel["topic"] . "\"><img src=\"" . $row_carousel["image_link"] . "\" class=\"d-block w-100\" title=\"\" alt=\"" . $row_carousel["topic"] . "\"></a>";
                    echo "</div>";
                    $i++;
                } ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    <?php
    }
    ?>
</section>
<?php
$sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='Highlight' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 5";
$result = $conn->query($sql);
if ($result && $result->num_rows >= 5) {
    echo "<section class=\"main-content-1block mx-lg-5 mx-md-4 mx-sm-1 mt-lg-4 mt-md-4 mt-sm-0 news-template4\">";
    echo "<div class=\"news-template4-headnews\">";
    echo "<h1>Highlight</h1>";
    echo "</div>";
    echo "<div class=\"news-template4-content\">";
    echo "<div class=\"container-fluid mx-0 px-lg-4 px-md-3 px-sm-2 px-0\">";
    echo "<div class=\"row gx-2 mx-0 px-lg-0 px-md-0 px-1\">";
    $sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='Highlight' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<div class=\"col-lg-6 col-md-6 col-sm-6 col-12 ps-lg-1 ps-md-1 ps-0 news-template4-firstnews p-0\">";
        echo "<div><a href=\"shownewsdetail.php?id=" . $row["id"] . "\">";
        echo "<div style=\"background-image:url('" . $row["picture_URL"] . "');\">";
        echo "</div></a></div></div>";
        echo "<div class=\"col-lg-6 col-md-6 col-sm-6 col-12 pe-1 news-template4-caption\"><a href=\"shownewsdetail.php?id=" . $row["id"] . "\">" . $row["topic"] . "</a>";
        echo "<div>" . convertDBToThai($row["update_date"]) . "</div></div>";
    }
    echo "</div>";
    echo "<div class=\"row gx-2 my-lg-2 my-md-2 mx-0\">";
    $sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='Highlight' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 1,4";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        // output data of each row
        while ($row = $result->fetch_assoc()) {
            echo "<div class=\"col-lg-3 col-md-4\">";
            echo "<a href=\"shownewsdetail.php?id=" . $row["id"] . "&typenews=Highlight\" title=\"" . $row["topic"] . "\">";
            echo "<div class=\"showSmallNews\"><figure class=\"fig-news\">";
            echo "<div class=\"d-lg-grid d-md-grid\" style=\"background-image:url('" . $row["picture_URL"] . "');\"></div>";
            echo "<div><figcaption style=\"background-color:var(--figcaptionbg1)\">" . $row["topic"] . "</figcaption><div>" . convertDBToThai($row["update_date"]) . "</div></div></figure></div></a></div>";
        }
        echo "<div class=\"col-12 text-lg-start text-md-start text-lg-end text-md-end text-center seeall-font pb-4\">";
        echo "<a href=\"showall.php?encryption=" . encryptmsg("pageno=1&typenews=Highlight") . "\" title=\"แสดง Highlight ทั้งหมด\">แสดงทั้งหมด</a>";
        echo "</div>";
    }
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</section>";
}
$sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='BAH Image Quiz' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 5";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    echo "<section class=\"main-content-1block mx-lg-5 mx-md-4 mx-sm-1 mt-lg-4 mt-md-4 mt-sm-0 news-template4\">";
    echo "<div class=\"news-template4-headnews\">";
    echo "<h1>BAH Image Quiz</h1>";
    echo "</div>";
    echo "<div class=\"news-template4-content\">";
    echo "<div class=\"container-fluid mx-0 px-lg-4 px-md-3 px-sm-2 px-0\">";
    echo "<div class=\"row gx-2 mx-0 px-lg-0 px-md-0 px-1\">";
    $sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='BAH Image Quiz' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<div class=\"col-lg-6 col-md-6 col-sm-6 col-12 ps-lg-1 ps-md-1 ps-0 news-template4-firstnews p-0\">";
        echo "<div><a href=\"shownewsdetail.php?id=" . $row["id"] . "\">";
        echo "<div style=\"background-image:url('" . $row["picture_URL"] . "');\">";
        echo "</div></a></div></div>";
        echo "<div class=\"col-lg-6 col-md-6 col-sm-6 col-12 pe-1 news-template4-caption\"><a href=\"shownewsdetail.php?id=" . $row["id"] . "\">" . $row["topic"] . "</a>";
        echo "<div>" . convertDBToThai($row["update_date"]) . "</div></div></div>";
    }
    echo "<div class=\"row gx-2 my-lg-2 my-md-2 mx-0\">";
    $sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='BAH Image Quiz' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 1,4";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        // output data of each row
        while ($row = $result->fetch_assoc()) {
            echo "<div class=\"col-lg-3 col-md-4\">";
            echo "<a href=\"shownewsdetail.php?id=" . $row["id"] . "&typenews=BAH Image Quiz\" title=\"" . $row["topic"] . "\">";
            echo "<div class=\"showSmallNews\"><figure class=\"fig-news\">";
            echo "<div class=\"d-lg-grid d-md-grid\" style=\"background-image:url('" . $row["picture_URL"] . "');\"></div>";
            echo "<div><figcaption style=\"background-color:var(--figcaptionbg1)\">" . $row["topic"] . "</figcaption><div>" . convertDBToThai($row["update_date"]) . "</div></div></figure></div></a></div>";
        }
        echo "<div class=\"col-12 text-lg-start text-md-start text-lg-end text-md-end text-center seeall-font pb-4\">";
        echo "<a href=\"showall.php?encryption=" . encryptmsg("pageno=1&typenews=BAH Image Quiz") . "\" title=\"แสดง BAH Image Quiz ทั้งหมด\">แสดงทั้งหมด</a>";
        echo "</div>";
    }
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</section>";
}


$sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='Activity' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 4";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<section class=\"main-content-1block mx-lg-5 mx-md-4 mx-sm-1 mt-lg-4 mt-md-4 mt-sm-0 news-template2\">";
    echo "<div class=\"news-template2-headnews\">";
    echo "<h1>Activity</h1>";
    echo "</div>";
    echo "<div class=\"news\">";
    echo "<div class=\"container-fluid mx-0 px-lg-4 px-md-3 px-sm-2 px-0 py-lg-4 py-md-4 py-3\">";
    echo "<div class=\"row gx-2 mx-lg-2 mx-md-2 mx-0\">";
    // output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<div class=\"col-lg-3 col-md-4\">";
        echo "<a href=\"shownewsdetail.php?id=" . $row["id"] . "&typenews=Activity\" title=\"" . $row["topic"] . "\">";
        echo "<div class=\"showSmallNews\"><figure class=\"fig-news\">";
        echo "<div class=\"d-lg-grid d-md-grid\" style=\"background-image:url('" . $row["picture_URL"] . "');\"></div>";
        echo "<div><figcaption style=\"background-color:var(--figcaptionbg1)\">" . $row["topic"] . "</figcaption><div>" . convertDBToThai($row["update_date"]) . "</div></div></figure></div></a></div>";
    }
    echo "<div class=\"col-12 text-lg-start text-md-start text-lg-end text-md-end text-center seeall-font\">";
    echo "<a href=\"showall.php?encryption=" . encryptmsg("pageno=1&typenews=Activity") . "\" title=\"แสดง Activity ทั้งหมด\">แสดงทั้งหมด</a>";
    echo "</div></div></div></section>";
}

$sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='Upcoming Events' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 5";
$result = $conn->query($sql);
$news_i = 0;
if ($result && $result->num_rows > 0) {
    echo "<section class=\"main-content-1block mx-lg-5 mx-md-4 mx-sm-1 mt-lg-4 mt-md-4 mt-sm-0 news-template3\">";
    echo "<div class=\"news-template3-headnews\">";
    echo "<h1>Upcoming Events</h1>";
    echo "</div>";
    echo "<div class=\"news-template3-grid\">";
    // output data of each row
    while ($row = $result->fetch_assoc()) {
        if ($news_i == 0) {
            echo "<div class=\"news-template3-firstnews\">";
            echo "<div><a href=\"shownewsdetail.php?id=" . $row["id"] . "\">";
            echo "<div style=\"background-image:url('" . $row["picture_URL"] . "');\"></div><div>" . $row["topic"];
            echo "<div>" . convertDBToThai($row["update_date"]) . "</div></div></a></div></div>";
        } else {
            echo "<div class=\"news-template3-othernews\">";
            echo "<div><a href=\"shownewsdetail.php?id=" . $row["id"] . "\">";
            echo "<div style=\"background-image:url('" . $row["picture_URL"] . "');\"></div><div>" . $row["topic"];
            echo "<div>" . convertDBToThai($row["update_date"]) . "</div></div></a></div></div>";
        }
        $news_i++;
    }
    echo "</div>";
    if ($result->num_rows < 1) {
        echo "<div class=\"col-12 news-template3-seeallnews text-center\"><span class=\"info-warning-font\">ไม่มีข่าวสาร</span></div>";
    } else {
        echo "<div class=\"col-12 news-template3-seeallnews text-center text-sm-center text-lg-end text-md-end\">";
        echo "<a href=\"showall.php?encryption=" . encryptmsg("pageno=1&typenews=Upcoming Events") . "\" title=\"แสดง Upcoming Events ทั้งหมด\">แสดงทั้งหมด</a>";
        echo "</div></div></div></section>";
    }
}
?>
<section class="main-content-1block mx-lg-5 mx-md-4 mx-sm-1 mt-lg-4 mt-md-4 mt-sm-0 news-template2">
    <div class="news-template2-headnews">
        <h1>Announcement</h1>
    </div>
    <!-- <div class="col-lg-12 col-md-12 col-sm-12 px-0"> -->
    <div class="news">
        <div class="container-fluid mx-0 px-lg-4 px-md-3 px-sm-2 px-0 py-lg-4 py-md-4 py-3">
            <div class="row gx-2 mx-lg-2 mx-md-2 mx-0">
                <?php
                $sql = "SELECT topic,picture_URL,id,update_date FROM news WHERE typenews='Annoucement' AND status='Y' ORDER BY pin DESC,update_date DESC LIMIT 4";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    // output data of each row
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class=\"col-lg-3 col-md-4\">";
                        echo "<a href=\"shownewsdetail.php?id=" . $row["id"] . "&typenews=Annoucement\" title=\"" . $row["topic"] . "\">";
                        echo "<div class=\"showSmallNews\"><figure class=\"fig-news\">";
                        echo "<div class=\"d-lg-grid d-md-grid\" style=\"background-image:url('" . $row["picture_URL"] . "');\"></div>";
                        echo "<div><figcaption style=\"background-color:var(--figcaptionbg1)\">" . $row["topic"] . "</figcaption><div>" . convertDBToThai($row["update_date"]) . "</div></div></figure></div></a></div>";
                    }
                    echo "<div class=\"col-12 text-lg-start text-md-start text-lg-end text-md-end text-center seeall-font\">";
                    echo "<a href=\"showall.php?encryption=" . encryptmsg("pageno=1&typenews=Annoucement") . "\" title=\"แสดง Annoucement ทั้งหมด\">แสดงทั้งหมด</a>";
                    echo "</div>";
                } 
                ?>
            </div>
        </div>
    </div>
</section>
<!-- <section class="main-content-1block-full medicshift pt-3 pb-3">
    <div class="medicshift-content mt-3 mb-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-3 text-center">
                    <h3>ตารางเวรแพทย์</h3><img src="images/medic.png" width="100%">
                </div>
                <div class="col-lg-5 col-md-5">
                    เนื้อหา
                </div>
            </div>
        </div>
    </div>
</section> -->
<?php
//$conn->close();
include "include/footer.php";
?>