<?php
session_start();
include "../config/db.php";
$id=$_GET["id"];
$r=$conn->query("SELECT image FROM projects WHERE id=$id")->fetch_assoc();
unlink("../uploads/".$r["image"]);
$conn->query("DELETE FROM projects WHERE id=$id");
header("Location: dashboard.php");
