(global["webpackJsonp"]=global["webpackJsonp"]||[]).push([["components/form/FormSwitchItem"],{"25c0":function(e,t,n){"use strict";n.r(t);var u=n("f624"),i=n("bdcf");for(var r in i)["default"].indexOf(r)<0&&function(e){n.d(t,e,(function(){return i[e]}))}(r);n("fece");var o=n("828b"),c=Object(o["a"])(i["default"],u["b"],u["c"],!1,null,"1bd864f0",null,!1,u["a"],void 0);t["default"]=c.exports},"7ed0":function(e,t,n){},"82ed":function(e,t,n){"use strict";Object.defineProperty(t,"__esModule",{value:!0}),t.default=void 0;var u={name:"FormSwitchItem",props:{value:{type:[String,Number,Boolean],default:""},label:{type:String,default:""},required:{type:Boolean,default:!1}},data:function(){return{}},methods:{handleChange:function(e){this.$emit("input",e?1:0)},handleBlur:function(e){this.$emit("blur",e?1:0)}}};t.default=u},bdcf:function(e,t,n){"use strict";n.r(t);var u=n("82ed"),i=n.n(u);for(var r in u)["default"].indexOf(r)<0&&function(e){n.d(t,e,(function(){return u[e]}))}(r);t["default"]=i.a},f624:function(e,t,n){"use strict";n.d(t,"b",(function(){return i})),n.d(t,"c",(function(){return r})),n.d(t,"a",(function(){return u}));var u={uSwitch:function(){return Promise.all([n.e("common/vendor"),n.e("uni_modules/uview-ui/components/u-switch/u-switch")]).then(n.bind(null,"bfb0"))}},i=function(){var e=this.$createElement;this._self._c},r=[]},fece:function(e,t,n){"use strict";var u=n("7ed0"),i=n.n(u);i.a}}]);
;(global["webpackJsonp"] = global["webpackJsonp"] || []).push([
    'components/form/FormSwitchItem-create-component',
    {
        'components/form/FormSwitchItem-create-component':(function(module, exports, __webpack_require__){
            __webpack_require__('df3c')['createComponent'](__webpack_require__("25c0"))
        })
    },
    [['components/form/FormSwitchItem-create-component']]
]);
