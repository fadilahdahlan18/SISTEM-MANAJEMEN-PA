import './bootstrap';
import QRCode from 'qrcode';
import { Chart, registerables } from 'chart.js';
import { Html5Qrcode } from 'html5-qrcode';

Chart.register(...registerables);
window.Chart = Chart;
window.Html5Qrcode = Html5Qrcode;

window.renderQrCanvas = function (container, text, size = 128) {
    if (!container) return;
    const canvas = document.createElement('canvas');
    QRCode.toCanvas(canvas, text, {
        width: size,
        margin: 1,
        color: {
            dark: '#1C1917',
            light: '#FFFFFF',
        },
    }, (error) => {
        if (!error) {
            container.innerHTML = '';
            container.appendChild(canvas);
        }
    });
};

window.downloadQrPng = function (text, filename = 'qr-aset.png') {
    QRCode.toDataURL(text, {
        width: 512,
        margin: 2,
        color: {
            dark: '#1C1917',
            light: '#FFFFFF',
        },
    }, (error, url) => {
        if (error) return;
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        link.click();
    });
};
