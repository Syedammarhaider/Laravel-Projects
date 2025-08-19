let alarmTime = null;
let alarmTimeout = null;
let isAlarmRinging = false;

function setAlarm() {
    const input = document.getElementById('alarmTime').value;
    if (!input) {
        alert('Please select a time first!');
        return;
    }

    alarmTime = input;
    document.getElementById('alarmMessage').textContent = `Alarm set for ${alarmTime}`;
    document.getElementById('stopButton').style.display = 'none';

    if (alarmTimeout) {
        clearInterval(alarmTimeout);
    }

    alarmTimeout = setInterval(checkAlarm, 1000);
}

function checkAlarm() {
    const now = new Date();
    const currentTime = now.toTimeString().slice(0, 5);

    if (currentTime === alarmTime && !isAlarmRinging) {
        ringAlarm();
    }
}

function ringAlarm() {
    isAlarmRinging = true;
    document.getElementById('alarmMessage').textContent = '⏰ Alarm Ringing!';
    const alarmSound = document.getElementById('alarmSound');
    alarmSound.play();
    document.body.style.backgroundColor = '#ff6f61';
    document.getElementById('stopButton').style.display = 'block';
    document.querySelector('.alarm-container').classList.add('active');

    clearInterval(alarmTimeout);
}

function stopAlarm() {
    isAlarmRinging = false;
    const alarmSound = document.getElementById('alarmSound');
    alarmSound.pause();
    alarmSound.currentTime = 0;
    document.getElementById('alarmMessage').textContent = 'Alarm stopped!';
    document.body.style.backgroundColor = '';
    document.getElementById('stopButton').style.display = 'none';
    document.querySelector('.alarm-container').classList.remove('active');
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Enter' && isAlarmRinging) {
        stopAlarm();
    }
});