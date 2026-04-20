<?php
include './admin/database/db.php';

if (isset($_SESSION['admin_no'])) {

    $admin_no = $_SESSION['admin_no'];
    $student = selectOne('students', ['admin_no' => $_SESSION['admin_no']]);
    $percentage = selectOne('percentage', ['admin_no' => $_SESSION['admin_no']]);
    $rank = "SELECT percentage, FIND_IN_SET(percentage, (SELECT GROUP_CONCAT(DISTINCT percentage ORDER BY percentage DESC) FROM percentage)) AS rank FROM percentage WHERE `admin_no` = $admin_no";
    $rank_no = $conn->query($rank);
    $record6 = $rank_no->fetch_array();
    $rank_position = $record6['rank'];
}




$settings = selectOne('settings', ['id' => 1]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title><?= $settings['title'] ?></title>
</head>

<body>
    <script>
        //window.print();
    </script>





    <div class="result_main">

    <a href="./check-result" class="btn">Back</a>

        <div class="result">
            <h2>Continuous Assessment of </h2> <span class="good"><?= $student['sname'] . ' ' . $student['fname'] . ' ' . $student['mname']?></span>
            <div class="percentage">
                <p>Percentage obtained by student (calculated for 12 subjects)</p><span><?= $percentage['percentage'] ?>% </span>
                <span class="margin-top">Position is : <?= $rank_position ?>
                    <?php
                    if ($rank_position == 1) {
                        echo 'st';
                    }elseif ($rank_position == 2) {
                        echo 'nd';
                    }elseif ($rank_position == 3) {
                        echo 'rd';
                    }elseif ($rank_position > 3) {
                        echo 'th';
                    }
                    ?>
                     </span>
            </div>
            <div class="cognitive">
                <div class="table-data">
                    <div class="order">
                        <div class="head">
                            <h3>Result</h3>
                            <i class='bx bx-search'></i>
                            <i class='bx bx-filter'></i>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th></th>

                                    <th>Marks Obt.</th>
                                    <th>Marks Obt.</th>
                                    <th>Marks Obt.</th>
                                    <th>Marks Obt.</th>
                                    <th>Marks Obt.</th>
                                    <th>Marks Obt.</th>
                                    <th>Class Avg.</th>
                                    <th>Position</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $sql = "SELECT * FROM `results` WHERE `admin_no` = $admin_no";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute();
                                $records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

                                foreach ($records as $key => $row) {
                                ?>

                                    <tr>
                                        <td><?php
                                            $subject = selectOne('subjects', ['id' => $row['subject_id']]);

                                            echo $subject['subject'];


                                            ?></td>
                                        <td><?= 40 ?></td>
                                        <td><?= $row['ca_score']  ?></td>
                                        <td><?= 60 ?></td>
                                        <td><?= $row['exam_score']  ?></td>
                                        <td><?= 100 ?></td>
                                        <td><?= $row['total_score']  ?></td>
                                        <td><?= $row['average_score']  ?></td>

                                        <td></td>

                                        <td <?php
                                            if ($row['remark'] == 'Excellent') {
                                                echo 'class="excellent"';
                                            } elseif ($row['remark'] == 'V.Good') {
                                                echo 'class="vgood"';
                                            } elseif ($row['remark'] == 'Good') {
                                                echo 'class="good"';
                                            } elseif ($row['remark'] == 'Average') {
                                                echo 'class="average"';
                                            } elseif ($row['remark'] == 'Fair') {
                                                echo 'class="fair"';
                                            } elseif ($row['remark'] == 'Poor') {
                                                echo 'class="poor"';
                                            }




                                            ?>><?= $row['remark'] ?></td>



                                    </tr>
                                <?php } ?>
                                <tr>
                                    <td>Total</td>
                                    <td>480</td>
                                    <td><?php
                                        $aggregate_ca = "SELECT SUM(`ca_score`) AS count FROM `results` WHERE `admin_no` = $admin_no ";
                                        $duration = $conn->query($aggregate_ca);
                                        $record = $duration->fetch_array();
                                        $average_ca = $record['count'];

                                        echo $average_ca;

                                        ?></td>
                                    <td>720</td>
                                    <td><?php
                                        $aggregate_exam = "SELECT SUM(`exam_score`) AS count1 FROM `results` WHERE `admin_no` = $admin_no ";
                                        $duration1 = $conn->query($aggregate_exam);
                                        $record1 = $duration1->fetch_array();
                                        $average_exam = $record1['count1'];

                                        echo $average_exam;

                                        ?></td>
                                    <td>1200</td>
                                    <td><?php
                                        $aggregate_total = "SELECT SUM(`total_score`) AS count2 FROM `results` WHERE `admin_no` = $admin_no ";
                                        $duration2 = $conn->query($aggregate_total);
                                        $record2 = $duration2->fetch_array();
                                        $average_total = $record2['count2'];

                                        echo $average_total;

                                        ?></td>
                                    <td><?php
                                        $aggregate_average = "SELECT SUM(`average_score`) AS count3 FROM `results` WHERE `admin_no` = $admin_no ";
                                        $duration3 = $conn->query($aggregate_average);
                                        $record3 = $duration3->fetch_array();
                                        $average_average = $record3['count3'];

                                        echo $average_average;

                                        ?></td>
                                    <td></td>
                                    <td></td>
                                </tr>


                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>






</body>

</html>