webpackJsonp([0],[
/* 0 */
/***/ (function(module, exports, __webpack_require__) {

__webpack_require__(1);
module.exports = __webpack_require__(2);


/***/ }),
/* 1 */
/***/ (function(module, exports) {

function validaCPF(cpf) {
    exp = /\.|\-/g;
    cpf = cpf.toString().replace(exp, "");

    exp2 = /1{11}|2{11}|3{11}|4{11}|5{11}|6{11}|7{11}|8{11}|9{11}|0{11}/;
    if (cpf.match(exp2)) {
        return false;
    }
    var digitoDigitado = eval(cpf.charAt(9) + cpf.charAt(10));
    var soma1 = 0,
        soma2 = 0;
    var vlr = 11;

    for (igx = 0; igx < 9; igx++) {
        soma1 += eval(Number(cpf.charAt(igx)) * (vlr - 1));
        soma2 += eval(Number(cpf.charAt(igx)) * vlr);
        vlr--;
    }
    soma1 = soma1 * 10 % 11 == 10 ? 0 : soma1 * 10 % 11;
    soma2 = (soma2 + 2 * soma1) * 10 % 11 == 10 ? 0 : (soma2 + 2 * soma1) * 10 % 11;

    var digitoGerado = soma1 * 10 + soma2;
    if (digitoGerado != digitoDigitado) return false;else return true;
}

/***/ }),
/* 2 */
/***/ (function(module, exports) {

// removed by extract-text-webpack-plugin

/***/ })
],[0]);