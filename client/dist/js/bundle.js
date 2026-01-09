/******/ (function() { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./client/src/boot/index.js":
/*!**********************************!*\
  !*** ./client/src/boot/index.js ***!
  \**********************************/
/***/ (function(__unused_webpack_module, __unused_webpack_exports, __webpack_require__) {



var _registerComponents = _interopRequireDefault(__webpack_require__(/*! boot/registerComponents */ "./client/src/boot/registerComponents.js"));
function _interopRequireDefault(e) { return e && e.__esModule ? e : { default: e }; }
window.document.addEventListener('DOMContentLoaded', () => {
  (0, _registerComponents.default)();
});

/***/ }),

/***/ "./client/src/boot/registerComponents.js":
/*!***********************************************!*\
  !*** ./client/src/boot/registerComponents.js ***!
  \***********************************************/
/***/ (function(__unused_webpack_module, exports, __webpack_require__) {



Object.defineProperty(exports, "__esModule", ({
  value: true
}));
exports["default"] = void 0;
var _Injector = _interopRequireDefault(__webpack_require__(/*! lib/Injector */ "lib/Injector"));
var _ExampleComponent = _interopRequireDefault(__webpack_require__(/*! components/ExampleComponent/ExampleComponent */ "./client/src/components/ExampleComponent/ExampleComponent.js"));
var _TitleField = _interopRequireDefault(__webpack_require__(/*! components/TitleField/TitleField */ "./client/src/components/TitleField/TitleField.js"));
function _interopRequireDefault(e) { return e && e.__esModule ? e : { default: e }; }
var _default = () => {
  _Injector.default.component.registerMany({
    ExampleComponent: _ExampleComponent.default,
    TitleField: _TitleField.default
  });
};
exports["default"] = _default;

/***/ }),

/***/ "./client/src/components/ExampleComponent/ExampleComponent.js":
/*!********************************************************************!*\
  !*** ./client/src/components/ExampleComponent/ExampleComponent.js ***!
  \********************************************************************/
/***/ (function(__unused_webpack_module, exports, __webpack_require__) {



Object.defineProperty(exports, "__esModule", ({
  value: true
}));
exports["default"] = void 0;
var _react = _interopRequireDefault(__webpack_require__(/*! react */ "react"));
function _interopRequireDefault(e) { return e && e.__esModule ? e : { default: e }; }
const ExampleComponent = () => _react.default.createElement("div", {
  className: "example-component"
}, "This is an example");
var _default = exports["default"] = ExampleComponent;

/***/ }),

/***/ "./client/src/components/TitleField/TitleField.js":
/*!********************************************************!*\
  !*** ./client/src/components/TitleField/TitleField.js ***!
  \********************************************************/
/***/ (function(__unused_webpack_module, exports, __webpack_require__) {



Object.defineProperty(exports, "__esModule", ({
  value: true
}));
exports["default"] = void 0;
var _react = _interopRequireDefault(__webpack_require__(/*! react */ "react"));
var _reactstrap = __webpack_require__(/*! reactstrap */ "reactstrap");
var _FieldHolder = _interopRequireDefault(__webpack_require__(/*! components/FieldHolder/FieldHolder */ "components/FieldHolder/FieldHolder"));
function _interopRequireDefault(e) { return e && e.__esModule ? e : { default: e }; }
const TitleField = props => {
  const {
    children
  } = props;
  const childrenWithProps = _react.default.Children.toArray(_react.default.Children.map(children, (child, index) => {
    const additionalProps = {};
    if (index === 0) {
      additionalProps.id = props.id;
      additionalProps.title = null;
    } else if (index === 1) {
      additionalProps.noHolder = true;
    }
    return _react.default.cloneElement(child, additionalProps);
  }));
  if (props.readOnly) {
    return _react.default.createElement("div", {
      className: "title-field--read-only"
    }, childrenWithProps);
  }
  if (childrenWithProps.length === 1) {
    return childrenWithProps[0];
  }
  return _react.default.createElement(_reactstrap.InputGroup, {
    className: "title-field"
  }, childrenWithProps[0], _react.default.createElement(_reactstrap.InputGroupText, null, childrenWithProps[1]));
};
var _default = exports["default"] = (0, _FieldHolder.default)(TitleField);

/***/ }),

/***/ "./client/src/entwine/example-file.js":
/*!********************************************!*\
  !*** ./client/src/entwine/example-file.js ***!
  \********************************************/
/***/ (function(__unused_webpack_module, __unused_webpack_exports, __webpack_require__) {

/* provided dependency */ var jQuery = __webpack_require__(/*! jquery */ "jquery");


(function ($) {
  $(document).ready(() => {});
})(jQuery);

/***/ }),

/***/ "components/FieldHolder/FieldHolder":
/*!******************************!*\
  !*** external "FieldHolder" ***!
  \******************************/
/***/ (function(module) {

module.exports = FieldHolder;

/***/ }),

/***/ "jquery":
/*!*************************!*\
  !*** external "jQuery" ***!
  \*************************/
/***/ (function(module) {

module.exports = jQuery;

/***/ }),

/***/ "lib/Injector":
/*!***************************!*\
  !*** external "Injector" ***!
  \***************************/
/***/ (function(module) {

module.exports = Injector;

/***/ }),

/***/ "react":
/*!************************!*\
  !*** external "React" ***!
  \************************/
/***/ (function(module) {

module.exports = React;

/***/ }),

/***/ "reactstrap":
/*!*****************************!*\
  !*** external "Reactstrap" ***!
  \*****************************/
/***/ (function(module) {

module.exports = Reactstrap;

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Check if module exists (development only)
/******/ 		if (__webpack_modules__[moduleId] === undefined) {
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be isolated against other modules in the chunk.
!function() {
/*!**************************************!*\
  !*** ./client/src/bundles/bundle.js ***!
  \**************************************/


__webpack_require__(/*! entwine/example-file */ "./client/src/entwine/example-file.js");
__webpack_require__(/*! boot */ "./client/src/boot/index.js");
}();
/******/ })()
;
//# sourceMappingURL=bundle.js.map