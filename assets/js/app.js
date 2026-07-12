// Smart Parking

document.addEventListener("DOMContentLoaded", function () {

    console.log("Smart Parking Ready");

});

// Đồng hồ thời gian thực

function updateClock(){

    const now = new Date();

    const time = now.toLocaleString("vi-VN");

    const clock = document.getElementById("clock");

    if(clock){

        clock.innerHTML = time;

    }

}

setInterval(updateClock,1000);

// Xác nhận xóa

function deleteData(){

    return confirm("Bạn có chắc muốn xóa?");

}