
function normalize(str) {
    return String(str).toLowerCase().replace(/[^a-z0-9]/g, '');
}


function isPalindrome(str) {
    const s = String(str);
    return s === s.split('').reverse().join('');
}

function isPalindromeSentence(input) {
    const s = normalize(input);
    return s === s.split('').reverse().join('');
}


    console.log(isPalindrome('level')); // true
    console.log(isPalindrome('Level')); // false (case-sensitive)
    console.log(isPalindromeSentence('A man, a plan, a canal: Panama')); // true
    console.log(isPalindromeSentence('No lemon, no melon'));
    
