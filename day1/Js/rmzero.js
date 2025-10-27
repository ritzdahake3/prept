
function removeLeadingZeros(input) {
    const s = String(input).trim();
    if (s === '') return '0';

    let sign = '';
    let str = s;
    if (str[0] === '+' || str[0] === '-') {
        sign = str[0];
        str = str.slice(1);
    }

    const parts = str.split('.');
    let intPart = (parts[0] || '').replace(/^0+/, '');
    if (intPart === '') intPart = '0';
    const fracPart = parts[1];

    let result = fracPart !== undefined ? `${intPart}.${fracPart}` : intPart;
    if (result === '0') return '0'; // normalize -0/+0 to 0
    return (sign === '+' ? '' : sign) + result;
}

// Examples
console.log(removeLeadingZeros('000123'));   // "123"
console.log(removeLeadingZeros('000'));      // "0"
console.log(removeLeadingZeros('-00045'));   // "-45"
console.log(removeLeadingZeros('000.450'));  // "0.450"
console.log(removeLeadingZeros('.45'));      // "0.45"
console.log(removeLeadingZeros('007'));        // "7"