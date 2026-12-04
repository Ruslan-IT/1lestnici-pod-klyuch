



const e$6 = "undefined" != typeof window,

    i$6 = e$6 && !("onscroll" in window) || "undefined" != typeof navigator && /(gle|ing|ro)bot|crawl|spider/i.test(navigator.userAgent),

    n$7 = e$6 && window.devicePixelRatio > 1;



const a$7 = {

    elements_selector: ".lazy",

    container: i$6 || e$6 ? document : null,

    threshold: 300,

    thresholds: null,

    data_src: "src",

    data_srcset: "srcset",

    data_sizes: "sizes",

    data_bg: "bg",

    data_bg_hidpi: "bg-hidpi",

    data_bg_multi: "bg-multi",

    data_bg_multi_hidpi: "bg-multi-hidpi",

    data_bg_set: "bg-set",

    data_poster: "poster",

    class_applied: "applied",

    class_loading: "loading",

    class_loaded: "loaded",

    class_error: "error",

    class_entered: "entered",

    class_exited: "exited",

    unobserve_completed: !0,

    unobserve_entered: !1,

    cancel_on_exit: !0,

    callback_enter: null,

    callback_exit: null,

    callback_applied: null,

    callback_loading: null,

    callback_loaded: null,

    callback_error: null,

    callback_finish: null,

    callback_cancel: null,

    use_native: !1,

    restore_on_error: !1

}, t$8 = l => Object.assign({}, a$7, l);



const t$7 = function (t, e) {

    let n;

    const i = "LazyLoad::Initialized", o = new t(e);

    try {

        n = new CustomEvent(i, {detail: {instance: o}});

    } catch (t) {

        n = document.createEvent("CustomEvent"), n.initCustomEvent(i, !1, !1, {instance: o});

    }

    window.dispatchEvent(n);

}, e$5 = (e, n) => {

    if (n) if (n.length) for (let i, o = 0; i = n[o]; o += 1) t$7(e, i); else t$7(e, n);

};



const s$4 = "src", t$6 = "srcset", r$5 = "sizes", e$4 = "poster", a$6 = "llOriginalAttrs", c$3 = "data";



const e$3 = "loading", d$3 = "loaded", o$5 = "applied", r$4 = "entered", a$5 = "error", n$6 = "native";



const r$3 = "data-", s$3 = "ll-status", o$4 = (t, e) => t.getAttribute(r$3 + e), i$5 = (t, e, l) => {

        const u = r$3 + e;

        null !== l ? t.setAttribute(u, l) : t.removeAttribute(u);

    }, a$4 = t => o$4(t, s$3), m$4 = (t, e) => i$5(t, s$3, e), b$2 = t => m$4(t, null), A$1 = t => null === a$4(t),

    c$2 = t => a$4(t) === e$3, d$2 = t => a$4(t) === a$5, f$2 = e => a$4(e) === n$6, p$1 = [e$3, d$3, o$5, a$5],

    x$2 = t => p$1.indexOf(a$4(t)) >= 0;



const o$3 = (o, t, i, n) => {

    o && "function" == typeof o && (void 0 === n ? void 0 === i ? o(t) : o(t, i) : o(t, i, n));

};



const o$2 = (o, t) => {

    e$6 && "" !== t && o.classList.add(t);

}, t$5 = (o, t) => {

    e$6 && "" !== t && o.classList.remove(t);

};



const e$2 = e => {

    e.llTempImage = document.createElement("IMG");

}, l$2 = e => {

    delete e.llTempImage;

}, m$3 = e => e.llTempImage;



const e$1 = (e, n) => {

    if (!n) return;

    const r = n._observer;

    r && r.unobserve(e);

}, n$5 = e => {

    e.disconnect();

}, r$2 = (n, r, o) => {

    r.unobserve_entered && e$1(n, o);

};



const o$1 = (o, t) => {

    o && (o.loadingCount += t);

}, t$4 = o => {

    o && (o.toLoadCount -= 1);

}, n$4 = (o, t) => {

    o && (o.toLoadCount = t);

}, a$3 = o => o.loadingCount > 0, d$1 = o => o.toLoadCount > 0;



const e = e => {

    let t = [];

    for (let r, a = 0; r = e.children[a]; a += 1) "SOURCE" === r.tagName && t.push(r);

    return t

}, t$3 = (t, r) => {

    const a = t.parentNode;

    a && "PICTURE" === a.tagName && e(a).forEach(r);

}, r$1 = (t, r) => {

    e(t).forEach(r);

};



const c$1 = [s$4], s$2 = [s$4, e$4], u$1 = [s$4, t$6, r$5], g$3 = [c$3], b$1 = e => !!e[a$6], i$4 = e => e[a$6],

    m$2 = e => delete e[a$6], f$1 = (e, r) => {

        if (b$1(e)) return;

        const o = {};

        r.forEach((t => {

            o[t] = e.getAttribute(t);

        })), e[a$6] = o;

    }, d = e => {

        b$1(e) || (e[a$6] = {backgroundImage: e.style.backgroundImage});

    }, k$1 = (t, e) => {

        if (!b$1(t)) return;

        const r = i$4(t);

        e.forEach((e => {

            ((t, e, r) => {

                r ? t.setAttribute(e, r) : t.removeAttribute(e);

            })(t, e, r[e]);

        }));

    }, I$2 = t => {

        if (!b$1(t)) return;

        const e = i$4(t);

        t.style.backgroundImage = e.backgroundImage;

    };



const E$1 = (t, a, s) => {

    o$2(t, a.class_applied), m$4(t, o$5), s && (a.unobserve_completed && e$1(t, a), o$3(a.callback_applied, t, s));

}, h = (t, a, s) => {

    o$2(t, a.class_loading), m$4(t, e$3), s && (o$1(s, 1), o$3(a.callback_loading, t, s));

}, v = (t, a, s) => {

    s && t.setAttribute(a, s);

}, y = (a, s) => {

    v(a, r$5, o$4(a, s.data_sizes)), v(a, t$6, o$4(a, s.data_srcset)), v(a, s$4, o$4(a, s.data_src));

}, M = (t, a) => {

    t$3(t, (t => {

        f$1(t, u$1), y(t, a);

    })), f$1(t, u$1), y(t, a);

}, N = (a, s) => {

    f$1(a, c$1), v(a, s$4, o$4(a, s.data_src));

}, O$1 = (s, o) => {

    r$1(s, (a => {

        f$1(a, c$1), v(a, s$4, o$4(a, o.data_src));

    })), f$1(s, s$2), v(s, e$4, o$4(s, o.data_poster)), v(s, s$4, o$4(s, o.data_src)), s.load();

}, S = (t, a) => {

    f$1(t, g$3), v(t, c$3, o$4(t, a.data_src));

}, /*$ = (a, s, o) => {

    const r = o$4(a, s.data_bg), m = o$4(a, s.data_bg_hidpi), i = n$7 && m ? m : r;

    i && (a.style.backgroundImage = `url("${i}")`, m$3(a).setAttribute(s$4, i), h(a, s, o));

},*/ x$1 = (t, a, s) => {

    const o = o$4(t, a.data_bg_multi), r = o$4(t, a.data_bg_multi_hidpi), m = n$7 && r ? r : o;

    m && (t.style.backgroundImage = m, E$1(t, a, s));

}, z = (t, a, s) => {

    const o = o$4(t, a.data_bg_set);

    if (!o) return;

    let r = o.split("|").map((t => `image-set(${t})`));

    t.style.backgroundImage = r.join(), E$1(t, a, s);

}, B = {IMG: M, IFRAME: N, VIDEO: O$1, OBJECT: S}, C = (t, a) => {

    const s = B[t.tagName];

    s && s(t, a);

}, D$1 = (t, a, s) => {

    const o = B[t.tagName];

    o && (o(t, a), h(t, a, s));

};



const _ = ["IMG", "IFRAME", "VIDEO", "OBJECT"], j$1 = r => _.indexOf(r.tagName) > -1, b = (r, o) => {

    !o || a$3(o) || d$1(o) || o$3(r.callback_finish, o);

}, L = (r, o, s) => {

    r.addEventListener(o, s), r.llEvLisnrs[o] = s;

}, u = (r, o, s) => {

    r.removeEventListener(o, s);

}, g$2 = r => !!r.llEvLisnrs, I$1 = (r, o, s) => {

    g$2(r) || (r.llEvLisnrs = {});

    const e = "VIDEO" === r.tagName ? "loadeddata" : "load";

    L(r, e, o), L(r, "error", s);

}, k = r => {

    if (!g$2(r)) return;

    const o = r.llEvLisnrs;

    for (let s in o) {

        const e = o[s];

        u(r, s, e);

    }

    delete r.llEvLisnrs;

}, O = (r, s, e) => {

    l$2(r), o$1(e, -1), t$4(e), t$5(r, s.class_loading), s.unobserve_completed && e$1(r, e);

}, x = (o, a, n, i) => {

    const m = f$2(a);

    O(a, n, i), o$2(a, n.class_loaded), m$4(a, d$3), o$3(n.callback_loaded, a, i), m || b(n, i);

}, A = (o, l, n, i) => {

    const m = f$2(l);

    O(l, n, i), o$2(l, n.class_error), m$4(l, a$5), o$3(n.callback_error, l, i), n.restore_on_error && k$1(l, u$1), m || b(n, i);

}, D = (r, o, s) => {

    const e = m$3(r) || r;

    g$2(e) || I$1(e, (t => {

        x(0, r, o, s), k(e);

    }), (t => {

        A(0, r, o, s), k(e);

    }));

};



const n$3 = (e, i, a) => {

    j$1(e) ? ((t, o, r) => {

        D(t, o, r), D$1(t, o, r);

    })(e, i, a) : ((m, e, i) => {

        e$2(m), D(m, e, i), d(m), $(m, e, i), x$1(m, e, i), z(m, e, i);

    })(e, i, a);

}, l$1 = (t, o, r) => {

    t.setAttribute("loading", "lazy"), D(t, o, r), C(t, o), m$4(t, n$6);

};



const m$1 = e => {

    e.removeAttribute(s$4), e.removeAttribute(t$6), e.removeAttribute(r$5);

}, i$3 = t => {

    t$3(t, (t => {

        m$1(t);

    })), m$1(t);

};



const f = s => {

    t$3(s, (s => {

        k$1(s, u$1);

    })), k$1(s, u$1);

}, n$2 = s => {

    r$1(s, (s => {

        k$1(s, c$1);

    })), k$1(s, s$2), s.load();

}, j = s => {

    k$1(s, c$1);

}, E = s => {

    k$1(s, g$3);

}, g$1 = {IMG: f, IFRAME: j, VIDEO: n$2, OBJECT: E}, I = (t, e) => {

    (s => {

        const o = g$1[s.tagName];

        o ? o(s) : I$2(s);

    })(t), ((o, t) => {

        A$1(o) || f$2(o) || (t$5(o, t.class_entered), t$5(o, t.class_exited), t$5(o, t.class_applied), t$5(o, t.class_loading), t$5(o, t.class_loaded), t$5(o, t.class_error));

    })(t, e), b$2(t), m$2(t);

};



const i$2 = (i, l, p, f$1) => {

    p.cancel_on_exit && c$2(i) && "IMG" === i.tagName && (k(i), i$3(i), f(i), t$5(i, p.class_loading), o$1(f$1, -1), b$2(i), o$3(p.callback_cancel, i, l, f$1));

};



const n$1 = (e, a, n, p) => {

    const f = x$2(e);

    m$4(e, r$4), o$2(e, n.class_entered), t$5(e, n.class_exited), r$2(e, n, p), o$3(n.callback_enter, e, a, p), f || n$3(e, n, p);

}, p = (o, s, r, m) => {

    A$1(o) || (o$2(o, r.class_exited), i$2(o, s, r, m), o$3(r.callback_exit, o, s, m));

};



const t$2 = ["IMG", "IFRAME", "VIDEO"], r = o => o.use_native && "loading" in HTMLImageElement.prototype,

    a$2 = (r, a, m) => {

        r.forEach((e => {

            -1 !== t$2.indexOf(e.tagName) && l$1(e, a, m);

        })), n$4(m, 0);

    };



const n = r => r.isIntersecting || r.intersectionRatio > 0, s$1 = (r, e) => {

    e.forEach((e => {

        r.observe(e);

    }));

}, i$1 = (r, e) => {

    n$5(r), s$1(r, e);

}, a$1 = (t, s) => {

    r(t) || (s._observer = new IntersectionObserver((o => {

        ((o, t, s) => {

            o.forEach((o => n(o) ? n$1(o.target, o, t, s) : p(o.target, o, t, s)));

        })(o, t, s);

    }), (r => ({

        root: r.container === document ? null : r.container,

        rootMargin: r.thresholds || r.threshold + "px"

    }))(t)));

};



const t$1 = e => Array.prototype.slice.call(e), l = e => e.container.querySelectorAll(e.elements_selector),

    o = r => t$1(r).filter(A$1), c = e => d$2(e), a = e => t$1(e).filter(c), i = (e, r) => o(e || l(r));



const t = (n, t) => {

    a(l(n)).forEach((r => {

        t$5(r, n.class_error), b$2(r);

    })), t.update();

}, m = (o, e) => {

    e$6 && (e._onlineHandler = () => {

        t(o, e);

    }, window.addEventListener("online", e._onlineHandler));

}, s = o => {

    e$6 && window.removeEventListener("online", o._onlineHandler);

};



const g = function (o, s) {

    const e = t$8(o);

    this._settings = e, this.loadingCount = 0, a$1(e, this), m(e, this), this.update(s);

};

g.prototype = {

    update: function (t) {

        const o = this._settings, s = i(t, o);

        n$4(this, s.length), i$6 ? this.loadAll(s) : r(o) ? a$2(s, o, this) : i$1(this._observer, s);

    }, destroy: function () {

        this._observer && this._observer.disconnect(), s(this), l(this._settings).forEach((t => {

            m$2(t);

        })), delete this._observer, delete this._settings, delete this._onlineHandler, delete this.loadingCount, delete this.toLoadCount;

    }, loadAll: function (t) {

        const o = this._settings;

        i(t, o).forEach((t => {

            e$1(t, this), n$3(t, o, this);

        }));

    }, restoreAll: function () {

        const t = this._settings;

        l(t).forEach((o => {

            I(o, t);

        }));

    }

}, g.load = (o, i) => {

    const e = t$8(i);

    n$3(o, e);

}, g.resetStatus = t => {

    b$2(t);

}, e$6 && e$5(g, window.lazyLoadOptions);



function DynamicAdapt(type) {

    this.type = type;

}



DynamicAdapt.prototype.init = function () {

    const _this = this;



    this.оbjects = [];

    this.daClassname = "_dynamic_adapt_";



    this.nodes = document.querySelectorAll("[data-da]");



    for (let i = 0; i < this.nodes.length; i++) {

        const node = this.nodes[i];

        const data = node.dataset.da.trim();

        const dataArray = data.split(",");

        const оbject = {};

        оbject.element = node;

        оbject.parent = node.parentNode;

        оbject.destination = document.querySelector(dataArray[0].trim());

        оbject.breakpoint = dataArray[1] ? dataArray[1].trim() : "767";

        оbject.place = dataArray[2] ? dataArray[2].trim() : "last";

        оbject.index = this.indexInParent(оbject.parent, оbject.element);

        this.оbjects.push(оbject);

    }

    this.arraySort(this.оbjects);



    this.mediaQueries = Array.prototype.map.call(this.оbjects, function (item) {

        return '(' + this.type + "-width: " + item.breakpoint + "px)," + item.breakpoint;

    }, this);

    this.mediaQueries = Array.prototype.filter.call(this.mediaQueries, function (item, index, self) {

        return Array.prototype.indexOf.call(self, item) === index;

    });



    for (let i = 0; i < this.mediaQueries.length; i++) {

        const media = this.mediaQueries[i];

        const mediaSplit = String.prototype.split.call(media, ',');

        const matchMedia = window.matchMedia(mediaSplit[0]);

        const mediaBreakpoint = mediaSplit[1];



        const оbjectsFilter = Array.prototype.filter.call(this.оbjects, function (item) {

            return item.breakpoint === mediaBreakpoint;

        });

        matchMedia.addEventListener('change', function () {

            _this.mediaHandler(matchMedia, оbjectsFilter);

        });

        this.mediaHandler(matchMedia, оbjectsFilter);

    }

};

DynamicAdapt.prototype.mediaHandler = function (matchMedia, оbjects) {

    if (matchMedia.matches) {

        for (let i = 0; i < оbjects.length; i++) {

            const оbject = оbjects[i];

            оbject.index = this.indexInParent(оbject.parent, оbject.element);

            this.moveTo(оbject.place, оbject.element, оbject.destination);

        }

    } else {

        for (let i = оbjects.length - 1; i >= 0; i--) {

            const оbject = оbjects[i];

            if (оbject.element.classList.contains(this.daClassname)) {

                this.moveBack(оbject.parent, оbject.element, оbject.index);

            }

        }

    }

};



DynamicAdapt.prototype.moveTo = function (place, element, destination) {

    element.classList.add(this.daClassname);

    if (place === 'last' || place >= destination.children.length) {

        destination.insertAdjacentElement('beforeend', element);

        return;

    }

    if (place === 'first') {

        destination.insertAdjacentElement('afterbegin', element);

        return;

    }

    destination.children[place].insertAdjacentElement('beforebegin', element);

};



DynamicAdapt.prototype.moveBack = function (parent, element, index) {

    element.classList.remove(this.daClassname);

    if (parent.children[index] !== undefined) {

        parent.children[index].insertAdjacentElement('beforebegin', element);

    } else {

        parent.insertAdjacentElement('beforeend', element);

    }

};



DynamicAdapt.prototype.indexInParent = function (parent, element) {

    const array = Array.prototype.slice.call(parent.children);

    return Array.prototype.indexOf.call(array, element);

};



DynamicAdapt.prototype.arraySort = function (arr) {

    if (this.type === "min") {

        Array.prototype.sort.call(arr, function (a, b) {

            if (a.breakpoint === b.breakpoint) {

                if (a.place === b.place) {

                    return 0;

                }



                if (a.place === "first" || b.place === "last") {

                    return -1;

                }



                if (a.place === "last" || b.place === "first") {

                    return 1;

                }



                return a.place - b.place;

            }



            return a.breakpoint - b.breakpoint;

        });

    } else {

        Array.prototype.sort.call(arr, function (a, b) {

            if (a.breakpoint === b.breakpoint) {

                if (a.place === b.place) {

                    return 0;

                }



                if (a.place === "first" || b.place === "last") {

                    return 1;

                }



                if (a.place === "last" || b.place === "first") {

                    return -1;

                }



                return b.place - a.place;

            }



            return b.breakpoint - a.breakpoint;

        });

        return;

    }

};

const da = new DynamicAdapt("max");

da.init();



const mask = (selector) => {

    function setMask() {

        let matrix = '+###############';



        maskList.forEach(item => {

            let code = item.code.replace(/[\s#]/g, ''),

                phone = this.value.replace(/[\s#-)(]/g, '');



            if (phone.includes(code)) {

                matrix = item.code;

            }

        });



        let i = 0,

            val = this.value.replace(/\D/g, '');

        if (val.length > 11) {
            return;
        }

        this.value = matrix.replace(/(?!\+)./g, function (a) {

            return /[#\d]/.test(a) && i < val.length ? val.charAt(i++) : i >= val.length ? '' : a;

        });

    }



    let inputs = document.querySelectorAll(selector);



    inputs.forEach(input => {

        input.addEventListener('input', setMask);

        input.addEventListener('focus', setMask);

        input.addEventListener('blur', setMask);

    });

};



const maskList = [

    {"code": "+247 ####"},

    {"code": "+290 ####"},

    {"code": "+290 ####"},

    {"code": "+683 ####"},

    {"code": "+690 ####"},

    {"code": "+500 #####"},

    {"code": "+676 #####"},

    {"code": "+677 #####"},

    {"code": "+678 #####"},

    {"code": "+688 2####"},

    {"code": "+49 ### ###"},

    {"code": "+682 ## ###"},

    {"code": "+686 ## ###"},

    {"code": "+688 90####"},

    {"code": "+95 ### ###"},

    {"code": "+298 ### ###"},

    {"code": "+376 ### ###"},

    {"code": "+387 ## ####"},

    {"code": "+508 ## ####"},

    {"code": "+597 ### ###"},

    {"code": "+672 1## ###"},

    {"code": "+672 3## ###"},

    {"code": "+681 ## ####"},

    {"code": "+685 ## ####"},

    {"code": "+687 ## ####"},

    {"code": "+850 ### ###"},

    {"code": "+230 ### ####"},

    {"code": "+239 ## #####"},

    {"code": "+245 # ######"},

    {"code": "+246 ### ####"},

    {"code": "+263 # ######"},

    {"code": "+269 ## #####"},

    {"code": "+297 ### ####"},

    {"code": "+299 ## ## ##"},

    {"code": "+354 ### ####"},

    {"code": "+372 ### ####"},

    {"code": "+387 ## #####"},

    {"code": "+49 ### ## ##"},

    {"code": "+501 ### ####"},

    {"code": "+507 ### ####"},

    {"code": "+592 ### ####"},

    {"code": "+597 ### ####"},

    {"code": "+599 ### ####"},

    {"code": "+599 ### ####"},

    {"code": "+599 ### ####"},

    {"code": "+60 # ### ###"},

    {"code": "+62 ## ### ##"},

    {"code": "+65 #### ####"},

    {"code": "+670 ### ####"},

    {"code": "+673 ### ####"},

    {"code": "+674 ### ####"},

    {"code": "+677 ### ####"},

    {"code": "+678 ## #####"},

    {"code": "+679 ## #####"},

    {"code": "+680 ### ####"},

    {"code": "+689 ## ## ##"},

    {"code": "+691 ### ####"},

    {"code": "+692 ### ####"},

    {"code": "+95 # ### ###"},

    {"code": "+960 ### ####"},

    {"code": "+220 ### ## ##"},

    {"code": "+232 ## ######"},

    {"code": "+234 ## ### ##"},

    {"code": "+237 #### ####"},

    {"code": "+238 ### ## ##"},

    {"code": "+248 # ### ###"},

    {"code": "+252 # ### ###"},

    {"code": "+252 # ### ###"},

    {"code": "+265 1 ### ###"},

    {"code": "+291 # ### ###"},

    {"code": "+350 ### #####"},

    {"code": "+356 #### ####"},

    {"code": "+372 #### ####"},

    {"code": "+373 #### ####"},

    {"code": "+47 ### ## ###"},

    {"code": "+49 ### ## ###"},

    {"code": "+504 #### ####"},

    {"code": "+505 #### ####"},

    {"code": "+506 #### ####"},

    {"code": "+52 ## ## ####"},

    {"code": "+53 # ### ####"},

    {"code": "+599 9### ####"},

    {"code": "+60 ## ### ###"},

    {"code": "+62 ## ### ###"},

    {"code": "+64 ## ### ###"},

    {"code": "+66 ## ### ###"},

    {"code": "+670 77# #####"},

    {"code": "+670 78# #####"},

    {"code": "+850 #### ####"},

    {"code": "+852 #### ####"},

    {"code": "+853 #### ####"},

    {"code": "+886 #### ####"},

    {"code": "+95 ## ### ###"},

    {"code": "+961 # ### ###"},

    {"code": "+965 #### ####"},

    {"code": "+967 # ### ###"},

    {"code": "+973 #### ####"},

    {"code": "+974 #### ####"},

    {"code": "+975 # ### ###"},

    {"code": "+1 ### ### ####"},

    {"code": "+1 242 ### ####"},

    {"code": "+1 246 ### ####"},

    {"code": "+1 264 ### ####"},

    {"code": "+1 268 ### ####"},

    {"code": "+1 284 ### ####"},

    {"code": "+1 340 ### ####"},

    {"code": "+1 345 ### ####"},

    {"code": "+1 441 ### ####"},

    {"code": "+1 473 ### ####"},

    {"code": "+1 649 ### ####"},

    {"code": "+1 664 ### ####"},

    {"code": "+1 670 ### ####"},

    {"code": "+1 671 ### ####"},

    {"code": "+1 684 ### ####"},

    {"code": "+1 721 ### ####"},

    {"code": "+1 758 ### ####"},

    {"code": "+1 767 ### ####"},

    {"code": "+1 784 ### ####"},

    {"code": "+1 809 ### ####"},

    {"code": "+1 829 ### ####"},

    {"code": "+1 849 ### ####"},

    {"code": "+1 868 ### ####"},

    {"code": "+1 869 ### ####"},

    {"code": "+1 876 ### ####"},

    {"code": "+216 ## ### ###"},

    {"code": "+218 ## ### ###"},

    {"code": "+222 ## ## ####"},

    {"code": "+223 ## ## ####"},

    {"code": "+224 ## ### ###"},

    {"code": "+225 ## ### ###"},

    {"code": "+226 ## ## ####"},

    {"code": "+227 ## ## ####"},

    {"code": "+228 ## ### ###"},

    {"code": "+229 ## ## ####"},

    {"code": "+231 ## ### ###"},

    {"code": "+234 ## ### ###"},

    {"code": "+236 ## ## ####"},

    {"code": "+241 # ## ## ##"},

    {"code": "+252 ## ### ###"},

    {"code": "+254 ### ######"},

    {"code": "+257 ## ## ####"},

    {"code": "+258 ## ### ###"},

    {"code": "+262 ##### ####"},

    {"code": "+262 ##### ####"},

    {"code": "+266 # ### ####"},

    {"code": "+267 ## ### ###"},

    {"code": "+268 ## ## ####"},

    {"code": "+27 ## ### ####"},

    {"code": "+31 ## ### ####"},

    {"code": "+32 ### ### ###"},

    {"code": "+33 ### ### ###"},

    {"code": "+34 ### ### ###"},

    {"code": "+357 ## ### ###"},

    {"code": "+36 ### ### ###"},

    {"code": "+370 ### ## ###"},

    {"code": "+371 ## ### ###"},

    {"code": "+374 ## ### ###"},

    {"code": "+377 ## ### ###"},

    {"code": "+382 ## ### ###"},

    {"code": "+385 ## ### ###"},

    {"code": "+386 ## ### ###"},

    {"code": "+389 ## ### ###"},

    {"code": "+39 6 698 #####"},

    {"code": "+40 ## ### ####"},

    {"code": "+41 ## ### ####"},

    {"code": "+45 ## ## ## ##"},

    {"code": "+46 ## ### ####"},

    {"code": "+48 ### ### ###"},

    {"code": "+49 ### ## ####"},

    {"code": "+502 # ### ####"},

    {"code": "+503 ## ## ####"},

    {"code": "+509 ## ## ####"},

    {"code": "+51 ### ### ###"},

    {"code": "+56 # #### ####"},

    {"code": "+591 # ### ####"},

    {"code": "+593 # ### ####"},

    {"code": "+594 ##### ####"},

    {"code": "+60 ## ### ####"},

    {"code": "+60 ### ### ###"},

    {"code": "+61 # #### ####"},

    {"code": "+62 ## ### ####"},

    {"code": "+62 8## ### ###"},

    {"code": "+64 ### ### ###"},

    {"code": "+66 ## ### ####"},

    {"code": "+675 ### ## ###"},

    {"code": "+81 ### ### ###"},

    {"code": "+82 ## ### ####"},

    {"code": "+84 ## #### ###"},

    {"code": "+850 ## ### ###"},

    {"code": "+855 ## ### ###"},

    {"code": "+856 ## ### ###"},

    {"code": "+880 ## ### ###"},

    {"code": "+93 ## ### ####"},

    {"code": "+94 ## ### ####"},

    {"code": "+961 ## ### ###"},

    {"code": "+966 # ### ####"},

    {"code": "+967 ## ### ###"},

    {"code": "+968 ## ### ###"},

    {"code": "+971 # ### ####"},

    {"code": "+972 # ### ####"},

    {"code": "+975 17 ### ###"},

    {"code": "+976 ## ## ####"},

    {"code": "+977 ## ### ###"},

    {"code": "+993 # ### ####"},

    {"code": "+20 ### ### ####"},

    {"code": "+211 ## ### ####"},

    {"code": "+212 ## #### ###"},

    {"code": "+213 ## ### ####"},

    {"code": "+218 21 ### ####"},

    {"code": "+221 ## ### ####"},

    {"code": "+233 ### ### ###"},

    {"code": "+235 ## ## ## ##"},

    {"code": "+240 ## ### ####"},

    {"code": "+242 ## ### ####"},

    {"code": "+243 ### ### ###"},

    {"code": "+244 ### ### ###"},

    {"code": "+249 ## ### ####"},

    {"code": "+250 ### ### ###"},

    {"code": "+251 ## ### ####"},

    {"code": "+253 ## ## ## ##"},

    {"code": "+255 ## ### ####"},

    {"code": "+256 ### ### ###"},

    {"code": "+260 ## ### ####"},

    {"code": "+261 ## ## #####"},

    {"code": "+264 ## ### ####"},

    {"code": "+265 # #### ####"},

    {"code": "+30 ### ### ####"},

    {"code": "+351 ## ### ####"},

    {"code": "+352 ### ### ###"},

    {"code": "+353 ### ### ###"},

    {"code": "+355 ### ### ###"},

    {"code": "+359 ### ### ###"},

    {"code": "+377 ### ### ###"},

    {"code": "+378 #### ######"},

    {"code": "+381 ## ### ####"},

    {"code": "+39 ### #### ###"},

    {"code": "+420 ### ### ###"},

    {"code": "+421 ### ### ###"},

    {"code": "+43 ### ### ####"},

    {"code": "+44 ## #### ####"},

    {"code": "+49 ### ### ####"},

    {"code": "+52 ### ### ####"},

    {"code": "+54 ### ### ####"},

    {"code": "+55 ## #### ####"},

    {"code": "+55 ## 7### ####"},

    {"code": "+57 ### ### ####"},

    {"code": "+58 ### ### ####"},

    {"code": "+590 ### ### ###"},

    {"code": "+593 ## ### ####"},

    {"code": "+595 ### ### ###"},

    {"code": "+598 # ### ## ##"},

    {"code": "+62 8## ### ####"},

    {"code": "+63 ### ### ####"},

    {"code": "+64 ### ### ####"},

    {"code": "+7 ### ### ## ##"},

    {"code": "+7 6## ### ## ##"},

    {"code": "+7 7## ### ## ##"},

    {"code": "+81 ## #### ####"},

    {"code": "+84 ### #### ###"},

    {"code": "+86 ### #### ###"},

    {"code": "+886 # #### ####"},

    {"code": "+90 ### ### ####"},

    {"code": "+91 #### ### ###"},

    {"code": "+92 ### ### ####"},

    {"code": "+962 # #### ####"},

    {"code": "+963 ## #### ###"},

    {"code": "+966 5 #### ####"},

    {"code": "+967 ### ### ###"},

    {"code": "+970 ## ### ####"},

    {"code": "+971 5# ### ####"},

    {"code": "+972 5# ### ####"},

    {"code": "+98 ### ### ####"},

    {"code": "+992 ## ### ####"},

    {"code": "+995 ### ### ###"},

    {"code": "+996 ### ### ###"},

    {"code": "+998 ## ### ####"},

    {"code": "+234 ### ### ####"},

    {"code": "+234 ### ### ####"},

    {"code": "+375 ## ### ## ##"},

    {"code": "+380 ## ### ## ##"},

    {"code": "+423 ### ### ####"},

    {"code": "+49 #### ### ####"},

    {"code": "+55 ## 9#### ####"},

    {"code": "+596 ### ## ## ##"},

    {"code": "+850 ### #### ###"},

    {"code": "+850 191 ### ####"},

    {"code": "+856 20## ### ###"},

    {"code": "+86 ### #### ####"},

    {"code": "+964 ### ### ####"},

    {"code": "+994 ## ### ## ##"},

    {"code": "+358 ### ### ## ##"},

    {"code": "+62 8## ### ## ###"},

    {"code": "+86 ## ##### #####"},

    {"code": "+850 #### #############"}

];





var __assign$1 = function () {

    __assign$1 = Object.assign || function __assign(t) {

        for (var s, i = 1, n = arguments.length; i < n; i++) {

            s = arguments[i];

            for (var p in s) if (Object.prototype.hasOwnProperty.call(s, p)) t[p] = s[p];

        }

        return t;

    };

    return __assign$1.apply(this, arguments);

};



function __spreadArrays() {

    for (var s = 0, i = 0, il = arguments.length; i < il; i++) s += arguments[i].length;

    for (var r = Array(s), k = 0, i = 0; i < il; i++)

        for (var a = arguments[i], j = 0, jl = a.length; j < jl; j++, k++)

            r[k] = a[j];

    return r;

}





var lGEvents$1 = {

    afterAppendSlide: 'lgAfterAppendSlide',

    init: 'lgInit',

    hasVideo: 'lgHasVideo',

    containerResize: 'lgContainerResize',

    updateSlides: 'lgUpdateSlides',

    afterAppendSubHtml: 'lgAfterAppendSubHtml',

    beforeOpen: 'lgBeforeOpen',

    afterOpen: 'lgAfterOpen',

    slideItemLoad: 'lgSlideItemLoad',

    beforeSlide: 'lgBeforeSlide',

    afterSlide: 'lgAfterSlide',

    posterClick: 'lgPosterClick',

    dragStart: 'lgDragStart',

    dragMove: 'lgDragMove',

    dragEnd: 'lgDragEnd',

    beforeNextSlide: 'lgBeforeNextSlide',

    beforePrevSlide: 'lgBeforePrevSlide',

    beforeClose: 'lgBeforeClose',

    afterClose: 'lgAfterClose',

    rotateLeft: 'lgRotateLeft',

    rotateRight: 'lgRotateRight',

    flipHorizontal: 'lgFlipHorizontal',

    flipVertical: 'lgFlipVertical',

    autoplay: 'lgAutoplay',

    autoplayStart: 'lgAutoplayStart',

    autoplayStop: 'lgAutoplayStop',

};



var lightGalleryCoreSettings = {

    mode: 'lg-slide',

    easing: 'ease',

    speed: 400,

    licenseKey: '0000-0000-000-0000',

    height: '100%',

    width: '100%',

    addClass: '',

    startClass: 'lg-start-zoom',

    backdropDuration: 300,

    container: '',

    startAnimationDuration: 400,

    zoomFromOrigin: true,

    hideBarsDelay: 0,

    showBarsAfter: 10000,

    slideDelay: 0,

    supportLegacyBrowser: true,

    allowMediaOverlap: false,

    videoMaxSize: '1280-720',

    loadYouTubePoster: true,

    defaultCaptionHeight: 0,

    ariaLabelledby: '',

    ariaDescribedby: '',

    resetScrollPosition: true,

    hideScrollbar: false,

    closable: true,

    swipeToClose: true,

    closeOnTap: true,

    showCloseIcon: true,

    showMaximizeIcon: false,

    loop: true,

    escKey: true,

    keyPress: true,

    trapFocus: true,

    controls: true,

    slideEndAnimation: true,

    hideControlOnEnd: false,

    mousewheel: false,

    getCaptionFromTitleOrAlt: true,

    appendSubHtmlTo: '.lg-sub-html',

    subHtmlSelectorRelative: false,

    preload: 2,

    numberOfSlideItemsInDom: 10,

    selector: '',

    selectWithin: '',

    nextHtml: '',

    prevHtml: '',

    index: 0,

    iframeWidth: '100%',

    iframeHeight: '100%',

    iframeMaxWidth: '100%',

    iframeMaxHeight: '100%',

    download: true,

    counter: true,

    appendCounterTo: '.lg-toolbar',

    swipeThreshold: 50,

    enableSwipe: true,

    enableDrag: true,

    dynamic: false,

    dynamicEl: [],

    extraProps: [],

    exThumbImage: '',

    isMobile: undefined,

    mobileSettings: {

        controls: false,

        showCloseIcon: false,

        download: false,

    },

    plugins: [],

    strings: {

        closeGallery: 'Close gallery',

        toggleMaximize: 'Toggle maximize',

        previousSlide: 'Previous slide',

        nextSlide: 'Next slide',

        download: 'Download',

        playVideo: 'Play video',

        mediaLoadingFailed: 'Oops... Failed to load content...',

    },

};



function initLgPolyfills() {

    (function () {

        if (typeof window.CustomEvent === 'function')

            return false;



        function CustomEvent(event, params) {

            params = params || {

                bubbles: false,

                cancelable: false,

                detail: null,

            };

            var evt = document.createEvent('CustomEvent');

            evt.initCustomEvent(event, params.bubbles, params.cancelable, params.detail);

            return evt;

        }



        window.CustomEvent = CustomEvent;

    })();

    (function () {

        if (!Element.prototype.matches) {

            Element.prototype.matches =

                Element.prototype.msMatchesSelector ||

                Element.prototype.webkitMatchesSelector;

        }

    })();

}



var lgQuery = (function () {

    function lgQuery(selector) {

        this.cssVenderPrefixes = [

            'TransitionDuration',

            'TransitionTimingFunction',

            'Transform',

            'Transition',

        ];

        this.selector = this._getSelector(selector);

        this.firstElement = this._getFirstEl();

        return this;

    }



    lgQuery.generateUUID = function () {

        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {

            var r = (Math.random() * 16) | 0, v = c == 'x' ? r : (r & 0x3) | 0x8;

            return v.toString(16);

        });

    };

    lgQuery.prototype._getSelector = function (selector, context) {

        if (context === void 0) {

            context = document;

        }

        if (typeof selector !== 'string') {

            return selector;

        }

        context = context || document;

        var fl = selector.substring(0, 1);

        if (fl === '#') {

            return context.querySelector(selector);

        } else {

            return context.querySelectorAll(selector);

        }

    };

    lgQuery.prototype._each = function (func) {

        if (!this.selector) {

            return this;

        }

        if (this.selector.length !== undefined) {

            [].forEach.call(this.selector, func);

        } else {

            func(this.selector, 0);

        }

        return this;

    };

    lgQuery.prototype._setCssVendorPrefix = function (el, cssProperty, value) {

        var property = cssProperty.replace(/-([a-z])/gi, function (s, group1) {

            return group1.toUpperCase();

        });

        if (this.cssVenderPrefixes.indexOf(property) !== -1) {

            el.style[property.charAt(0).toLowerCase() + property.slice(1)] = value;

            el.style['webkit' + property] = value;

            el.style['moz' + property] = value;

            el.style['ms' + property] = value;

            el.style['o' + property] = value;

        } else {

            el.style[property] = value;

        }

    };

    lgQuery.prototype._getFirstEl = function () {

        if (this.selector && this.selector.length !== undefined) {

            return this.selector[0];

        } else {

            return this.selector;

        }

    };

    lgQuery.prototype.isEventMatched = function (event, eventName) {

        var eventNamespace = eventName.split('.');

        return event

            .split('.')

            .filter(function (e) {

                return e;

            })

            .every(function (e) {

                return eventNamespace.indexOf(e) !== -1;

            });

    };

    lgQuery.prototype.attr = function (attr, value) {

        if (value === undefined) {

            if (!this.firstElement) {

                return '';

            }

            return this.firstElement.getAttribute(attr);

        }

        this._each(function (el) {

            el.setAttribute(attr, value);

        });

        return this;

    };

    lgQuery.prototype.find = function (selector) {

        return $LG(this._getSelector(selector, this.selector));

    };

    lgQuery.prototype.first = function () {

        if (this.selector && this.selector.length !== undefined) {

            return $LG(this.selector[0]);

        } else {

            return $LG(this.selector);

        }

    };

    lgQuery.prototype.eq = function (index) {

        return $LG(this.selector[index]);

    };

    lgQuery.prototype.parent = function () {

        return $LG(this.selector.parentElement);

    };

    lgQuery.prototype.get = function () {

        return this._getFirstEl();

    };

    lgQuery.prototype.removeAttr = function (attributes) {

        var attrs = attributes.split(' ');

        this._each(function (el) {

            attrs.forEach(function (attr) {

                return el.removeAttribute(attr);

            });

        });

        return this;

    };

    lgQuery.prototype.wrap = function (className) {

        if (!this.firstElement) {

            return this;

        }

        var wrapper = document.createElement('div');

        wrapper.className = className;

        this.firstElement.parentNode.insertBefore(wrapper, this.firstElement);

        this.firstElement.parentNode.removeChild(this.firstElement);

        wrapper.appendChild(this.firstElement);

        return this;

    };

    lgQuery.prototype.addClass = function (classNames) {

        if (classNames === void 0) {

            classNames = '';

        }

        this._each(function (el) {

            classNames.split(' ').forEach(function (className) {

                if (className) {

                    el.classList.add(className);

                }

            });

        });

        return this;

    };

    lgQuery.prototype.removeClass = function (classNames) {

        this._each(function (el) {

            classNames.split(' ').forEach(function (className) {

                if (className) {

                    el.classList.remove(className);

                }

            });

        });

        return this;

    };

    lgQuery.prototype.hasClass = function (className) {

        if (!this.firstElement) {

            return false;

        }

        return this.firstElement.classList.contains(className);

    };

    lgQuery.prototype.hasAttribute = function (attribute) {

        if (!this.firstElement) {

            return false;

        }

        return this.firstElement.hasAttribute(attribute);

    };

    lgQuery.prototype.toggleClass = function (className) {

        if (!this.firstElement) {

            return this;

        }

        if (this.hasClass(className)) {

            this.removeClass(className);

        } else {

            this.addClass(className);

        }

        return this;

    };

    lgQuery.prototype.css = function (property, value) {

        var _this = this;

        this._each(function (el) {

            _this._setCssVendorPrefix(el, property, value);

        });

        return this;

    };

    lgQuery.prototype.on = function (events, listener) {

        var _this = this;

        if (!this.selector) {

            return this;

        }

        events.split(' ').forEach(function (event) {

            if (!Array.isArray(lgQuery.eventListeners[event])) {

                lgQuery.eventListeners[event] = [];

            }

            lgQuery.eventListeners[event].push(listener);

            _this.selector.addEventListener(event.split('.')[0], listener);

        });

        return this;

    };

    lgQuery.prototype.once = function (event, listener) {

        var _this = this;

        this.on(event, function () {

            _this.off(event);

            listener(event);

        });

        return this;

    };

    lgQuery.prototype.off = function (event) {

        var _this = this;

        if (!this.selector) {

            return this;

        }

        Object.keys(lgQuery.eventListeners).forEach(function (eventName) {

            if (_this.isEventMatched(event, eventName)) {

                lgQuery.eventListeners[eventName].forEach(function (listener) {

                    _this.selector.removeEventListener(eventName.split('.')[0], listener);

                });

                lgQuery.eventListeners[eventName] = [];

            }

        });

        return this;

    };

    lgQuery.prototype.trigger = function (event, detail) {

        if (!this.firstElement) {

            return this;

        }

        var customEvent = new CustomEvent(event.split('.')[0], {

            detail: detail || null,

        });

        this.firstElement.dispatchEvent(customEvent);

        return this;

    };

    lgQuery.prototype.load = function (url) {

        var _this = this;

        fetch(url)

            .then(function (res) {

                return res.text();

            })

            .then(function (html) {

                _this.selector.innerHTML = html;

            });

        return this;

    };

    lgQuery.prototype.html = function (html) {

        if (html === undefined) {

            if (!this.firstElement) {

                return '';

            }

            return this.firstElement.innerHTML;

        }

        this._each(function (el) {

            el.innerHTML = html;

        });

        return this;

    };

    lgQuery.prototype.append = function (html) {

        this._each(function (el) {

            if (typeof html === 'string') {

                el.insertAdjacentHTML('beforeend', html);

            } else {

                el.appendChild(html);

            }

        });

        return this;

    };

    lgQuery.prototype.prepend = function (html) {

        this._each(function (el) {

            el.insertAdjacentHTML('afterbegin', html);

        });

        return this;

    };

    lgQuery.prototype.remove = function () {

        this._each(function (el) {

            el.parentNode.removeChild(el);

        });

        return this;

    };

    lgQuery.prototype.empty = function () {

        this._each(function (el) {

            el.innerHTML = '';

        });

        return this;

    };

    lgQuery.prototype.scrollTop = function (scrollTop) {

        if (scrollTop !== undefined) {

            document.body.scrollTop = scrollTop;

            document.documentElement.scrollTop = scrollTop;

            return this;

        } else {

            return (window.pageYOffset ||

                document.documentElement.scrollTop ||

                document.body.scrollTop ||

                0);

        }

    };

    lgQuery.prototype.scrollLeft = function (scrollLeft) {

        if (scrollLeft !== undefined) {

            document.body.scrollLeft = scrollLeft;

            document.documentElement.scrollLeft = scrollLeft;

            return this;

        } else {

            return (window.pageXOffset ||

                document.documentElement.scrollLeft ||

                document.body.scrollLeft ||

                0);

        }

    };

    lgQuery.prototype.offset = function () {

        if (!this.firstElement) {

            return {

                left: 0,

                top: 0,

            };

        }

        var rect = this.firstElement.getBoundingClientRect();

        var bodyMarginLeft = $LG('body').style().marginLeft;

        return {

            left: rect.left - parseFloat(bodyMarginLeft) + this.scrollLeft(),

            top: rect.top + this.scrollTop(),

        };

    };

    lgQuery.prototype.style = function () {

        if (!this.firstElement) {

            return {};

        }

        return (this.firstElement.currentStyle ||

            window.getComputedStyle(this.firstElement));

    };

    lgQuery.prototype.width = function () {

        var style = this.style();

        return (this.firstElement.clientWidth -

            parseFloat(style.paddingLeft) -

            parseFloat(style.paddingRight));

    };

    lgQuery.prototype.height = function () {

        var style = this.style();

        return (this.firstElement.clientHeight -

            parseFloat(style.paddingTop) -

            parseFloat(style.paddingBottom));

    };

    lgQuery.eventListeners = {};

    return lgQuery;

}());



function $LG(selector) {

    initLgPolyfills();

    return new lgQuery(selector);

}



var defaultDynamicOptions = [

    'src',

    'sources',

    'subHtml',

    'subHtmlUrl',

    'html',

    'video',

    'poster',

    'slideName',

    'responsive',

    'srcset',

    'sizes',

    'iframe',

    'downloadUrl',

    'download',

    'width',

    'facebookShareUrl',

    'tweetText',

    'iframeTitle',

    'twitterShareUrl',

    'pinterestShareUrl',

    'pinterestText',

    'fbHtml',

    'disqusIdentifier',

    'disqusUrl',

];



function convertToData(attr) {

    if (attr === 'href') {

        return 'src';

    }

    attr = attr.replace('data-', '');

    attr = attr.charAt(0).toLowerCase() + attr.slice(1);

    attr = attr.replace(/-([a-z])/g, function (g) {

        return g[1].toUpperCase();

    });

    return attr;

}



var utils = {

    getSize: function (el, container, spacing, defaultLgSize) {

        if (spacing === void 0) {

            spacing = 0;

        }

        var LGel = $LG(el);

        var lgSize = LGel.attr('data-lg-size') || defaultLgSize;

        if (!lgSize) {

            return;

        }

        var isResponsiveSizes = lgSize.split(',');

        if (isResponsiveSizes[1]) {

            var wWidth = window.innerWidth;

            for (var i = 0; i < isResponsiveSizes.length; i++) {

                var size_1 = isResponsiveSizes[i];

                var responsiveWidth = parseInt(size_1.split('-')[2], 10);

                if (responsiveWidth > wWidth) {

                    lgSize = size_1;

                    break;

                }

                if (i === isResponsiveSizes.length - 1) {

                    lgSize = size_1;

                }

            }

        }

        var size = lgSize.split('-');

        var width = parseInt(size[0], 10);

        var height = parseInt(size[1], 10);

        var cWidth = container.width();

        var cHeight = container.height() - spacing;

        var maxWidth = Math.min(cWidth, width);

        var maxHeight = Math.min(cHeight, height);

        var ratio = Math.min(maxWidth / width, maxHeight / height);

        return {width: width * ratio, height: height * ratio};

    },

    getTransform: function (el, container, top, bottom, imageSize) {

        if (!imageSize) {

            return;

        }

        var LGel = $LG(el).find('img').first();

        if (!LGel.get()) {

            return;

        }

        var containerRect = container.get().getBoundingClientRect();

        var wWidth = containerRect.width;

        var wHeight = container.height() - (top + bottom);

        var elWidth = LGel.width();

        var elHeight = LGel.height();

        var elStyle = LGel.style();

        var x = (wWidth - elWidth) / 2 -

            LGel.offset().left +

            (parseFloat(elStyle.paddingLeft) || 0) +

            (parseFloat(elStyle.borderLeft) || 0) +

            $LG(window).scrollLeft() +

            containerRect.left;

        var y = (wHeight - elHeight) / 2 -

            LGel.offset().top +

            (parseFloat(elStyle.paddingTop) || 0) +

            (parseFloat(elStyle.borderTop) || 0) +

            $LG(window).scrollTop() +

            top;

        var scX = elWidth / imageSize.width;

        var scY = elHeight / imageSize.height;

        var transform = 'translate3d(' +

            (x *= -1) +

            'px, ' +

            (y *= -1) +

            'px, 0) scale3d(' +

            scX +

            ', ' +

            scY +

            ', 1)';

        return transform;

    },

    getIframeMarkup: function (iframeWidth, iframeHeight, iframeMaxWidth, iframeMaxHeight, src, iframeTitle) {

        var title = iframeTitle ? 'title="' + iframeTitle + '"' : '';

        return "<div class=\"lg-video-cont lg-has-iframe\" style=\"width:" + iframeWidth + "; max-width:" + iframeMaxWidth + "; height: " + iframeHeight + "; max-height:" + iframeMaxHeight + "\">\n                    <iframe class=\"lg-object\" frameborder=\"0\" " + title + " src=\"" + src + "\"  allowfullscreen=\"true\"></iframe>\n                </div>";

    },

    getImgMarkup: function (index, src, altAttr, srcset, sizes, sources) {

        var srcsetAttr = srcset ? "srcset=\"" + srcset + "\"" : '';

        var sizesAttr = sizes ? "sizes=\"" + sizes + "\"" : '';

        var imgMarkup = "<img " + altAttr + " " + srcsetAttr + "  " + sizesAttr + " class=\"lg-object lg-image\" data-index=\"" + index + "\" src=\"" + src + "\" />";

        var sourceTag = '';

        if (sources) {

            var sourceObj = typeof sources === 'string' ? JSON.parse(sources) : sources;

            sourceTag = sourceObj.map(function (source) {

                var attrs = '';

                Object.keys(source).forEach(function (key) {

                    attrs += " " + key + "=\"" + source[key] + "\"";

                });

                return "<source " + attrs + "></source>";

            });

        }

        return "" + sourceTag + imgMarkup;

    },

    getResponsiveSrc: function (srcItms) {

        var rsWidth = [];

        var rsSrc = [];

        var src = '';

        for (var i = 0; i < srcItms.length; i++) {

            var _src = srcItms[i].split(' ');

            if (_src[0] === '') {

                _src.splice(0, 1);

            }

            rsSrc.push(_src[0]);

            rsWidth.push(_src[1]);

        }

        var wWidth = window.innerWidth;

        for (var j = 0; j < rsWidth.length; j++) {

            if (parseInt(rsWidth[j], 10) > wWidth) {

                src = rsSrc[j];

                break;

            }

        }

        return src;

    },

    isImageLoaded: function (img) {

        if (!img)

            return false;

        if (!img.complete) {

            return false;

        }

        if (img.naturalWidth === 0) {

            return false;

        }

        return true;

    },

    getVideoPosterMarkup: function (_poster, dummyImg, videoContStyle, playVideoString, _isVideo) {

        var videoClass = '';

        if (_isVideo && _isVideo.youtube) {

            videoClass = 'lg-has-youtube';

        } else if (_isVideo && _isVideo.vimeo) {

            videoClass = 'lg-has-vimeo';

        } else {

            videoClass = 'lg-has-html5';

        }

        return "<div class=\"lg-video-cont " + videoClass + "\" style=\"" + videoContStyle + "\">\n                <div class=\"lg-video-play-button\">\n                <svg\n                    viewBox=\"0 0 20 20\"\n                    preserveAspectRatio=\"xMidYMid\"\n                    focusable=\"false\"\n                    aria-labelledby=\"" + playVideoString + "\"\n                    role=\"img\"\n                    class=\"lg-video-play-icon\"\n                >\n                    <title>" + playVideoString + "</title>\n                    <polygon class=\"lg-video-play-icon-inner\" points=\"1,0 20,10 1,20\"></polygon>\n                </svg>\n                <svg class=\"lg-video-play-icon-bg\" viewBox=\"0 0 50 50\" focusable=\"false\">\n                    <circle cx=\"50%\" cy=\"50%\" r=\"20\"></circle></svg>\n                <svg class=\"lg-video-play-icon-circle\" viewBox=\"0 0 50 50\" focusable=\"false\">\n                    <circle cx=\"50%\" cy=\"50%\" r=\"20\"></circle>\n                </svg>\n            </div>\n            " + (dummyImg || '') + "\n            <img class=\"lg-object lg-video-poster\" src=\"" + _poster + "\" />\n        </div>";

    },

    getFocusableElements: function (container) {

        var elements = container.querySelectorAll('a[href]:not([disabled]), button:not([disabled]), textarea:not([disabled]), input[type="text"]:not([disabled]), input[type="radio"]:not([disabled]), input[type="checkbox"]:not([disabled]), select:not([disabled])');

        var visibleElements = [].filter.call(elements, function (element) {

            var style = window.getComputedStyle(element);

            return style.display !== 'none' && style.visibility !== 'hidden';

        });

        return visibleElements;

    },

    getDynamicOptions: function (items, extraProps, getCaptionFromTitleOrAlt, exThumbImage) {

        var dynamicElements = [];

        var availableDynamicOptions = __spreadArrays(defaultDynamicOptions, extraProps);

        [].forEach.call(items, function (item) {

            var dynamicEl = {};

            for (var i = 0; i < item.attributes.length; i++) {

                var attr = item.attributes[i];

                if (attr.specified) {

                    var dynamicAttr = convertToData(attr.name);

                    var label = '';

                    if (availableDynamicOptions.indexOf(dynamicAttr) > -1) {

                        label = dynamicAttr;

                    }

                    if (label) {

                        dynamicEl[label] = attr.value;

                    }

                }

            }

            var currentItem = $LG(item);

            var alt = currentItem.find('img').first().attr('alt');

            var title = currentItem.attr('title');

            var thumb = exThumbImage

                ? currentItem.attr(exThumbImage)

                : currentItem.find('img').first().attr('src');

            dynamicEl.thumb = thumb;

            if (getCaptionFromTitleOrAlt && !dynamicEl.subHtml) {

                dynamicEl.subHtml = title || alt || '';

            }

            dynamicEl.alt = alt || title || '';

            dynamicElements.push(dynamicEl);

        });

        return dynamicElements;

    },

    isMobile: function () {

        return /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

    },

    isVideo: function (src, isHTML5VIdeo, index) {

        if (!src) {

            if (isHTML5VIdeo) {

                return {

                    html5: true,

                };

            } else {

                console.error('lightGallery :- data-src is not provided on slide item ' +

                    (index + 1) +

                    '. Please make sure the selector property is properly configured. More info - https://www.lightgalleryjs.com/demos/html-markup/');

                return;

            }

        }

        var youtube = src.match(/\/\/(?:www\.)?youtu(?:\.be|be\.com|be-nocookie\.com)\/(?:watch\?v=|embed\/)?([a-z0-9\-\_\%]+)([\&|?][\S]*)*/i);

        var vimeo = src.match(/\/\/(?:www\.)?(?:player\.)?vimeo.com\/(?:video\/)?([0-9a-z\-_]+)(.*)?/i);

        var wistia = src.match(/https?:\/\/(.+)?(wistia\.com|wi\.st)\/(medias|embed)\/([0-9a-z\-_]+)(.*)/);

        if (youtube) {

            return {

                youtube: youtube,

            };

        } else if (vimeo) {

            return {

                vimeo: vimeo,

            };

        } else if (wistia) {

            return {

                wistia: wistia,

            };

        }

    },

};





var lgId = 0;

var LightGallery = (function () {

    function LightGallery(element, options) {

        this.lgOpened = false;

        this.index = 0;

        this.plugins = [];

        this.lGalleryOn = false;

        this.lgBusy = false;

        this.currentItemsInDom = [];

        this.prevScrollTop = 0;

        this.bodyPaddingRight = 0;

        this.isDummyImageRemoved = false;

        this.dragOrSwipeEnabled = false;

        this.mediaContainerPosition = {

            top: 0,

            bottom: 0,

        };

        if (!element) {

            return this;

        }

        lgId++;

        this.lgId = lgId;

        this.el = element;

        this.LGel = $LG(element);

        this.generateSettings(options);

        this.buildModules();

        if (this.settings.dynamic &&

            this.settings.dynamicEl !== undefined &&

            !Array.isArray(this.settings.dynamicEl)) {

            throw 'When using dynamic mode, you must also define dynamicEl as an Array.';

        }

        this.galleryItems = this.getItems();

        this.normalizeSettings();

        this.init();

        this.validateLicense();

        return this;

    }



    LightGallery.prototype.generateSettings = function (options) {

        this.settings = __assign$1(__assign$1({}, lightGalleryCoreSettings), options);

        if (this.settings.isMobile &&

        typeof this.settings.isMobile === 'function'

            ? this.settings.isMobile()

            : utils.isMobile()) {

            var mobileSettings = __assign$1(__assign$1({}, this.settings.mobileSettings), this.settings.mobileSettings);

            this.settings = __assign$1(__assign$1({}, this.settings), mobileSettings);

        }

    };

    LightGallery.prototype.normalizeSettings = function () {

        if (this.settings.slideEndAnimation) {

            this.settings.hideControlOnEnd = false;

        }

        if (!this.settings.closable) {

            this.settings.swipeToClose = false;

        }

        this.zoomFromOrigin = this.settings.zoomFromOrigin;

        if (this.settings.dynamic) {

            this.zoomFromOrigin = false;

        }

        if (!this.settings.container) {

            this.settings.container = document.body;

        }

        this.settings.preload = Math.min(this.settings.preload, this.galleryItems.length);

    };

    LightGallery.prototype.init = function () {

        var _this = this;

        this.addSlideVideoInfo(this.galleryItems);

        this.buildStructure();

        this.LGel.trigger(lGEvents$1.init, {

            instance: this,

        });

        if (this.settings.keyPress) {

            this.keyPress();

        }

        setTimeout(function () {

            _this.enableDrag();

            _this.enableSwipe();

            _this.triggerPosterClick();

        }, 50);

        this.arrow();

        if (this.settings.mousewheel) {

            this.mousewheel();

        }

        if (!this.settings.dynamic) {

            this.openGalleryOnItemClick();

        }

    };

    LightGallery.prototype.openGalleryOnItemClick = function () {

        var _this = this;

        var _loop_1 = function (index) {

            var element = this_1.items[index];

            var $element = $LG(element);

            var uuid = lgQuery.generateUUID();

            $element

                .attr('data-lg-id', uuid)

                .on("click.lgcustom-item-" + uuid, function (e) {

                    e.preventDefault();

                    var currentItemIndex = _this.settings.index || index;

                    _this.openGallery(currentItemIndex, element);

                });

        };

        var this_1 = this;

        for (var index = 0; index < this.items.length; index++) {

            _loop_1(index);

        }

    };

    LightGallery.prototype.buildModules = function () {

        var _this = this;

        this.settings.plugins.forEach(function (plugin) {

            _this.plugins.push(new plugin(_this, $LG));

        });

    };

    LightGallery.prototype.validateLicense = function () {

        if (!this.settings.licenseKey) {

            console.error('Please provide a valid license key');

        } else if (this.settings.licenseKey === '0000-0000-000-0000') {

            console.warn("lightGallery: " + this.settings.licenseKey + " license key is not valid for production use");

        }

    };

    LightGallery.prototype.getSlideItem = function (index) {

        return $LG(this.getSlideItemId(index));

    };

    LightGallery.prototype.getSlideItemId = function (index) {

        return "#lg-item-" + this.lgId + "-" + index;

    };

    LightGallery.prototype.getIdName = function (id) {

        return id + "-" + this.lgId;

    };

    LightGallery.prototype.getElementById = function (id) {

        return $LG("#" + this.getIdName(id));

    };

    LightGallery.prototype.manageSingleSlideClassName = function () {

        if (this.galleryItems.length < 2) {

            this.outer.addClass('lg-single-item');

        } else {

            this.outer.removeClass('lg-single-item');

        }

    };

    LightGallery.prototype.buildStructure = function () {

        var _this = this;

        var container = this.$container && this.$container.get();

        if (container) {

            return;

        }

        var controls = '';

        var subHtmlCont = '';

        if (this.settings.controls) {

            controls = "<button type=\"button\" id=\"" + this.getIdName('lg-prev') + "\" aria-label=\"" + this.settings.strings['previousSlide'] + "\" class=\"lg-prev lg-icon\"> " + this.settings.prevHtml + " </button>\n                <button type=\"button\" id=\"" + this.getIdName('lg-next') + "\" aria-label=\"" + this.settings.strings['nextSlide'] + "\" class=\"lg-next lg-icon\"> " + this.settings.nextHtml + " </button>";

        }

        if (this.settings.appendSubHtmlTo !== '.lg-item') {

            subHtmlCont =

                '<div class="lg-sub-html" role="status" aria-live="polite"></div>';

        }

        var addClasses = '';

        if (this.settings.allowMediaOverlap) {

            addClasses += 'lg-media-overlap ';

        }

        var ariaLabelledby = this.settings.ariaLabelledby

            ? 'aria-labelledby="' + this.settings.ariaLabelledby + '"'

            : '';

        var ariaDescribedby = this.settings.ariaDescribedby

            ? 'aria-describedby="' + this.settings.ariaDescribedby + '"'

            : '';

        var containerClassName = "lg-container " + this.settings.addClass + " " + (document.body !== this.settings.container ? 'lg-inline' : '');

        var closeIcon = this.settings.closable && this.settings.showCloseIcon

            ? "<button type=\"button\" aria-label=\"" + this.settings.strings['closeGallery'] + "\" id=\"" + this.getIdName('lg-close') + "\" class=\"lg-close lg-icon\"></button>"

            : '';

        var maximizeIcon = this.settings.showMaximizeIcon

            ? "<button type=\"button\" aria-label=\"" + this.settings.strings['toggleMaximize'] + "\" id=\"" + this.getIdName('lg-maximize') + "\" class=\"lg-maximize lg-icon\"></button>"

            : '';

        var template = "\n        <div class=\"" + containerClassName + "\" id=\"" + this.getIdName('lg-container') + "\" tabindex=\"-1\" aria-modal=\"true\" " + ariaLabelledby + " " + ariaDescribedby + " role=\"dialog\"\n        >\n            <div id=\"" + this.getIdName('lg-backdrop') + "\" class=\"lg-backdrop\"></div>\n\n            <div id=\"" + this.getIdName('lg-outer') + "\" class=\"lg-outer lg-use-css3 lg-css3 lg-hide-items " + addClasses + " \">\n\n              <div id=\"" + this.getIdName('lg-content') + "\" class=\"lg-content\">\n                <div id=\"" + this.getIdName('lg-inner') + "\" class=\"lg-inner\">\n                </div>\n                " + controls + "\n              </div>\n                <div id=\"" + this.getIdName('lg-toolbar') + "\" class=\"lg-toolbar lg-group\">\n                    " + maximizeIcon + "\n                    " + closeIcon + "\n                    </div>\n                    " + (this.settings.appendSubHtmlTo === '.lg-outer'

            ? subHtmlCont

            : '') + "\n                <div id=\"" + this.getIdName('lg-components') + "\" class=\"lg-components\">\n                    " + (this.settings.appendSubHtmlTo === '.lg-sub-html'

            ? subHtmlCont

            : '') + "\n                </div>\n            </div>\n        </div>\n        ";

        $LG(this.settings.container).append(template);

        if (document.body !== this.settings.container) {

            $LG(this.settings.container).css('position', 'relative');

        }

        this.outer = this.getElementById('lg-outer');

        this.$lgComponents = this.getElementById('lg-components');

        this.$backdrop = this.getElementById('lg-backdrop');

        this.$container = this.getElementById('lg-container');

        this.$inner = this.getElementById('lg-inner');

        this.$content = this.getElementById('lg-content');

        this.$toolbar = this.getElementById('lg-toolbar');

        this.$backdrop.css('transition-duration', this.settings.backdropDuration + 'ms');

        var outerClassNames = this.settings.mode + " ";

        this.manageSingleSlideClassName();

        if (this.settings.enableDrag) {

            outerClassNames += 'lg-grab ';

        }

        this.outer.addClass(outerClassNames);

        this.$inner.css('transition-timing-function', this.settings.easing);

        this.$inner.css('transition-duration', this.settings.speed + 'ms');

        if (this.settings.download) {

            this.$toolbar.append("<a id=\"" + this.getIdName('lg-download') + "\" target=\"_blank\" rel=\"noopener\" aria-label=\"" + this.settings.strings['download'] + "\" download class=\"lg-download lg-icon\"></a>");

        }

        this.counter();

        $LG(window).on("resize.lg.global" + this.lgId + " orientationchange.lg.global" + this.lgId, function () {

            _this.refreshOnResize();

        });

        this.hideBars();

        this.manageCloseGallery();

        this.toggleMaximize();

        this.initModules();

    };

    LightGallery.prototype.refreshOnResize = function () {

        if (this.lgOpened) {

            var currentGalleryItem = this.galleryItems[this.index];

            var __slideVideoInfo = currentGalleryItem.__slideVideoInfo;

            this.mediaContainerPosition = this.getMediaContainerPosition();

            var _a = this.mediaContainerPosition, top_1 = _a.top, bottom = _a.bottom;

            this.currentImageSize = utils.getSize(this.items[this.index], this.outer, top_1 + bottom, __slideVideoInfo && this.settings.videoMaxSize);

            if (__slideVideoInfo) {

                this.resizeVideoSlide(this.index, this.currentImageSize);

            }

            if (this.zoomFromOrigin && !this.isDummyImageRemoved) {

                var imgStyle = this.getDummyImgStyles(this.currentImageSize);

                this.outer

                    .find('.lg-current .lg-dummy-img')

                    .first()

                    .attr('style', imgStyle);

            }

            this.LGel.trigger(lGEvents$1.containerResize);

        }

    };

    LightGallery.prototype.resizeVideoSlide = function (index, imageSize) {

        var lgVideoStyle = this.getVideoContStyle(imageSize);

        var currentSlide = this.getSlideItem(index);

        currentSlide.find('.lg-video-cont').attr('style', lgVideoStyle);

    };

    LightGallery.prototype.updateSlides = function (items, index) {

        if (this.index > items.length - 1) {

            this.index = items.length - 1;

        }

        if (items.length === 1) {

            this.index = 0;

        }

        if (!items.length) {

            this.closeGallery();

            return;

        }

        var currentSrc = this.galleryItems[index].src;

        this.galleryItems = items;

        this.updateControls();

        this.$inner.empty();

        this.currentItemsInDom = [];

        var _index = 0;

        this.galleryItems.some(function (galleryItem, itemIndex) {

            if (galleryItem.src === currentSrc) {

                _index = itemIndex;

                return true;

            }

            return false;

        });

        this.currentItemsInDom = this.organizeSlideItems(_index, -1);

        this.loadContent(_index, true);

        this.getSlideItem(_index).addClass('lg-current');

        this.index = _index;

        this.updateCurrentCounter(_index);

        this.LGel.trigger(lGEvents$1.updateSlides);

    };

    LightGallery.prototype.getItems = function () {

        this.items = [];

        if (!this.settings.dynamic) {

            if (this.settings.selector === 'this') {

                this.items.push(this.el);

            } else if (this.settings.selector) {

                if (typeof this.settings.selector === 'string') {

                    if (this.settings.selectWithin) {

                        var selectWithin = $LG(this.settings.selectWithin);

                        this.items = selectWithin

                            .find(this.settings.selector)

                            .get();

                    } else {

                        this.items = this.el.querySelectorAll(this.settings.selector);

                    }

                } else {

                    this.items = this.settings.selector;

                }

            } else {

                this.items = this.el.children;

            }

            return utils.getDynamicOptions(this.items, this.settings.extraProps, this.settings.getCaptionFromTitleOrAlt, this.settings.exThumbImage);

        } else {

            return this.settings.dynamicEl || [];

        }

    };

    LightGallery.prototype.shouldHideScrollbar = function () {

        return (this.settings.hideScrollbar &&

            document.body === this.settings.container);

    };

    LightGallery.prototype.hideScrollbar = function () {

        if (!this.shouldHideScrollbar()) {

            return;

        }

        this.bodyPaddingRight = parseFloat($LG('body').style().paddingRight);

        var bodyRect = document.documentElement.getBoundingClientRect();

        var scrollbarWidth = window.innerWidth - bodyRect.width;

        $LG(document.body).css('padding-right', scrollbarWidth + this.bodyPaddingRight + 'px');

        $LG(document.body).addClass('lg-overlay-open');

    };

    LightGallery.prototype.resetScrollBar = function () {

        if (!this.shouldHideScrollbar()) {

            return;

        }

        $LG(document.body).css('padding-right', this.bodyPaddingRight + 'px');

        $LG(document.body).removeClass('lg-overlay-open');

    };

    LightGallery.prototype.openGallery = function (index, element) {

        var _this = this;

        if (index === void 0) {

            index = this.settings.index;

        }

        if (this.lgOpened)

            return;

        this.lgOpened = true;

        this.outer.removeClass('lg-hide-items');

        this.hideScrollbar();

        this.$container.addClass('lg-show');

        var itemsToBeInsertedToDom = this.getItemsToBeInsertedToDom(index, index);

        this.currentItemsInDom = itemsToBeInsertedToDom;

        var items = '';

        itemsToBeInsertedToDom.forEach(function (item) {

            items = items + ("<div id=\"" + item + "\" class=\"lg-item\"></div>");

        });

        this.$inner.append(items);

        this.addHtml(index);

        var transform = '';

        this.mediaContainerPosition = this.getMediaContainerPosition();

        var _a = this.mediaContainerPosition, top = _a.top, bottom = _a.bottom;

        if (!this.settings.allowMediaOverlap) {

            this.setMediaContainerPosition(top, bottom);

        }

        var __slideVideoInfo = this.galleryItems[index].__slideVideoInfo;

        if (this.zoomFromOrigin && element) {

            this.currentImageSize = utils.getSize(element, this.outer, top + bottom, __slideVideoInfo && this.settings.videoMaxSize);

            transform = utils.getTransform(element, this.outer, top, bottom, this.currentImageSize);

        }

        if (!this.zoomFromOrigin || !transform) {

            this.outer.addClass(this.settings.startClass);

            this.getSlideItem(index).removeClass('lg-complete');

        }

        var timeout = this.settings.zoomFromOrigin

            ? 100

            : this.settings.backdropDuration;

        setTimeout(function () {

            _this.outer.addClass('lg-components-open');

        }, timeout);

        this.index = index;

        this.LGel.trigger(lGEvents$1.beforeOpen);

        this.getSlideItem(index).addClass('lg-current');

        this.lGalleryOn = false;

        this.prevScrollTop = $LG(window).scrollTop();

        setTimeout(function () {

            if (_this.zoomFromOrigin && transform) {

                var currentSlide_1 = _this.getSlideItem(index);

                currentSlide_1.css('transform', transform);

                setTimeout(function () {

                    currentSlide_1

                        .addClass('lg-start-progress lg-start-end-progress')

                        .css('transition-duration', _this.settings.startAnimationDuration + 'ms');

                    _this.outer.addClass('lg-zoom-from-image');

                });

                setTimeout(function () {

                    currentSlide_1.css('transform', 'translate3d(0, 0, 0)');

                }, 100);

            }

            setTimeout(function () {

                _this.$backdrop.addClass('in');

                _this.$container.addClass('lg-show-in');

            }, 10);

            setTimeout(function () {

                if (_this.settings.trapFocus &&

                    document.body === _this.settings.container) {

                    _this.trapFocus();

                }

            }, _this.settings.backdropDuration + 50);

            if (!_this.zoomFromOrigin || !transform) {

                setTimeout(function () {

                    _this.outer.addClass('lg-visible');

                }, _this.settings.backdropDuration);

            }

            _this.slide(index, false, false, false);

            _this.LGel.trigger(lGEvents$1.afterOpen);

        });

        if (document.body === this.settings.container) {

            $LG('html').addClass('lg-on');

        }

    };

    LightGallery.prototype.getMediaContainerPosition = function () {

        if (this.settings.allowMediaOverlap) {

            return {

                top: 0,

                bottom: 0,

            };

        }

        var top = this.$toolbar.get().clientHeight || 0;

        var subHtml = this.outer.find('.lg-components .lg-sub-html').get();

        var captionHeight = this.settings.defaultCaptionHeight ||

            (subHtml && subHtml.clientHeight) ||

            0;

        var thumbContainer = this.outer.find('.lg-thumb-outer').get();

        var thumbHeight = thumbContainer ? thumbContainer.clientHeight : 0;

        var bottom = thumbHeight + captionHeight;

        return {

            top: top,

            bottom: bottom,

        };

    };

    LightGallery.prototype.setMediaContainerPosition = function (top, bottom) {

        if (top === void 0) {

            top = 0;

        }

        if (bottom === void 0) {

            bottom = 0;

        }

        this.$content.css('top', top + 'px').css('bottom', bottom + 'px');

    };

    LightGallery.prototype.hideBars = function () {

        var _this = this;

        setTimeout(function () {

            _this.outer.removeClass('lg-hide-items');

            if (_this.settings.hideBarsDelay > 0) {

                _this.outer.on('mousemove.lg click.lg touchstart.lg', function () {

                    _this.outer.removeClass('lg-hide-items');

                    clearTimeout(_this.hideBarTimeout);

                    _this.hideBarTimeout = setTimeout(function () {

                        _this.outer.addClass('lg-hide-items');

                    }, _this.settings.hideBarsDelay);

                });

                _this.outer.trigger('mousemove.lg');

            }

        }, this.settings.showBarsAfter);

    };

    LightGallery.prototype.initPictureFill = function ($img) {

        if (this.settings.supportLegacyBrowser) {

            try {

                picturefill({

                    elements: [$img.get()],

                });

            } catch (e) {

                console.warn('lightGallery :- If you want srcset or picture tag to be supported for older browser please include picturefil javascript library in your document.');

            }

        }

    };

    LightGallery.prototype.counter = function () {

        if (this.settings.counter) {

            var counterHtml = "<div class=\"lg-counter\" role=\"status\" aria-live=\"polite\">\n                <span id=\"" + this.getIdName('lg-counter-current') + "\" class=\"lg-counter-current\">" + (this.index + 1) + " </span> /\n                <span id=\"" + this.getIdName('lg-counter-all') + "\" class=\"lg-counter-all\">" + this.galleryItems.length + " </span></div>";

            this.outer.find(this.settings.appendCounterTo).append(counterHtml);

        }

    };

    LightGallery.prototype.addHtml = function (index) {

        var subHtml;

        var subHtmlUrl;

        if (this.galleryItems[index].subHtmlUrl) {

            subHtmlUrl = this.galleryItems[index].subHtmlUrl;

        } else {

            subHtml = this.galleryItems[index].subHtml;

        }

        if (!subHtmlUrl) {

            if (subHtml) {

                var fL = subHtml.substring(0, 1);

                if (fL === '.' || fL === '#') {

                    if (this.settings.subHtmlSelectorRelative &&

                        !this.settings.dynamic) {

                        subHtml = $LG(this.items)

                            .eq(index)

                            .find(subHtml)

                            .first()

                            .html();

                    } else {

                        subHtml = $LG(subHtml).first().html();

                    }

                }

            } else {

                subHtml = '';

            }

        }

        if (this.settings.appendSubHtmlTo !== '.lg-item') {

            if (subHtmlUrl) {

                this.outer.find('.lg-sub-html').load(subHtmlUrl);

            } else {

                this.outer.find('.lg-sub-html').html(subHtml);

            }

        } else {

            var currentSlide = $LG(this.getSlideItemId(index));

            if (subHtmlUrl) {

                currentSlide.load(subHtmlUrl);

            } else {

                currentSlide.append("<div class=\"lg-sub-html\">" + subHtml + "</div>");

            }

        }

        if (typeof subHtml !== 'undefined' && subHtml !== null) {

            if (subHtml === '') {

                this.outer

                    .find(this.settings.appendSubHtmlTo)

                    .addClass('lg-empty-html');

            } else {

                this.outer

                    .find(this.settings.appendSubHtmlTo)

                    .removeClass('lg-empty-html');

            }

        }

        this.LGel.trigger(lGEvents$1.afterAppendSubHtml, {

            index: index,

        });

    };

    LightGallery.prototype.preload = function (index) {

        for (var i = 1; i <= this.settings.preload; i++) {

            if (i >= this.galleryItems.length - index) {

                break;

            }

            this.loadContent(index + i, false);

        }

        for (var j = 1; j <= this.settings.preload; j++) {

            if (index - j < 0) {

                break;

            }

            this.loadContent(index - j, false);

        }

    };

    LightGallery.prototype.getDummyImgStyles = function (imageSize) {

        if (!imageSize)

            return '';

        return "width:" + imageSize.width + "px;\n                margin-left: -" + imageSize.width / 2 + "px;\n                margin-top: -" + imageSize.height / 2 + "px;\n                height:" + imageSize.height + "px";

    };

    LightGallery.prototype.getVideoContStyle = function (imageSize) {

        if (!imageSize)

            return '';

        return "width:" + imageSize.width + "px;\n                height:" + imageSize.height + "px";

    };

    LightGallery.prototype.getDummyImageContent = function ($currentSlide, index, alt) {

        var $currentItem;

        if (!this.settings.dynamic) {

            $currentItem = $LG(this.items).eq(index);

        }

        if ($currentItem) {

            var _dummyImgSrc = void 0;

            if (!this.settings.exThumbImage) {

                _dummyImgSrc = $currentItem.find('img').first().attr('src');

            } else {

                _dummyImgSrc = $currentItem.attr(this.settings.exThumbImage);

            }

            if (!_dummyImgSrc)

                return '';

            var imgStyle = this.getDummyImgStyles(this.currentImageSize);

            var dummyImgContent = "<img " + alt + " style=\"" + imgStyle + "\" class=\"lg-dummy-img\" src=\"" + _dummyImgSrc + "\" />";

            $currentSlide.addClass('lg-first-slide');

            this.outer.addClass('lg-first-slide-loading');

            return dummyImgContent;

        }

        return '';

    };

    LightGallery.prototype.setImgMarkup = function (src, $currentSlide, index) {

        var currentGalleryItem = this.galleryItems[index];

        var alt = currentGalleryItem.alt, srcset = currentGalleryItem.srcset, sizes = currentGalleryItem.sizes,

            sources = currentGalleryItem.sources;

        var imgContent = '';

        var altAttr = alt ? 'alt="' + alt + '"' : '';

        if (this.isFirstSlideWithZoomAnimation()) {

            imgContent = this.getDummyImageContent($currentSlide, index, altAttr);

        } else {

            imgContent = utils.getImgMarkup(index, src, altAttr, srcset, sizes, sources);

        }

        var imgMarkup = "<picture class=\"lg-img-wrap\"> " + imgContent + "</picture>";

        $currentSlide.prepend(imgMarkup);

    };

    LightGallery.prototype.onSlideObjectLoad = function ($slide, isHTML5VideoWithoutPoster, onLoad, onError) {

        var mediaObject = $slide.find('.lg-object').first();

        if (utils.isImageLoaded(mediaObject.get()) ||

            isHTML5VideoWithoutPoster) {

            onLoad();

        } else {

            mediaObject.on('load.lg error.lg', function () {

                onLoad && onLoad();

            });

            mediaObject.on('error.lg', function () {

                onError && onError();

            });

        }

    };

    LightGallery.prototype.onLgObjectLoad = function (currentSlide, index, delay, speed, isFirstSlide, isHTML5VideoWithoutPoster) {

        var _this = this;

        this.onSlideObjectLoad(currentSlide, isHTML5VideoWithoutPoster, function () {

            _this.triggerSlideItemLoad(currentSlide, index, delay, speed, isFirstSlide);

        }, function () {

            currentSlide.addClass('lg-complete lg-complete_');

            currentSlide.html('<span class="lg-error-msg">' +

                _this.settings.strings['mediaLoadingFailed'] +

                '</span>');

        });

    };

    LightGallery.prototype.triggerSlideItemLoad = function ($currentSlide, index, delay, speed, isFirstSlide) {

        var _this = this;

        var currentGalleryItem = this.galleryItems[index];

        var _speed = isFirstSlide &&

        this.getSlideType(currentGalleryItem) === 'video' &&

        !currentGalleryItem.poster

            ? speed

            : 0;

        setTimeout(function () {

            $currentSlide.addClass('lg-complete lg-complete_');

            _this.LGel.trigger(lGEvents$1.slideItemLoad, {

                index: index,

                delay: delay || 0,

                isFirstSlide: isFirstSlide,

            });

        }, _speed);

    };

    LightGallery.prototype.isFirstSlideWithZoomAnimation = function () {

        return !!(!this.lGalleryOn &&

            this.zoomFromOrigin &&

            this.currentImageSize);

    };

    LightGallery.prototype.addSlideVideoInfo = function (items) {

        var _this = this;

        items.forEach(function (element, index) {

            element.__slideVideoInfo = utils.isVideo(element.src, !!element.video, index);

            if (element.__slideVideoInfo &&

                _this.settings.loadYouTubePoster &&

                !element.poster &&

                element.__slideVideoInfo.youtube) {

                element.poster = "//img.youtube.com/vi/" + element.__slideVideoInfo.youtube[1] + "/maxresdefault.jpg";

            }

        });

    };

    LightGallery.prototype.loadContent = function (index, rec) {

        var _this = this;

        var currentGalleryItem = this.galleryItems[index];

        var $currentSlide = $LG(this.getSlideItemId(index));

        var poster = currentGalleryItem.poster, srcset = currentGalleryItem.srcset, sizes = currentGalleryItem.sizes,

            sources = currentGalleryItem.sources;

        var src = currentGalleryItem.src;

        var video = currentGalleryItem.video;

        var _html5Video = video && typeof video === 'string' ? JSON.parse(video) : video;

        if (currentGalleryItem.responsive) {

            var srcDyItms = currentGalleryItem.responsive.split(',');

            src = utils.getResponsiveSrc(srcDyItms) || src;

        }

        var videoInfo = currentGalleryItem.__slideVideoInfo;

        var lgVideoStyle = '';

        var iframe = !!currentGalleryItem.iframe;

        var isFirstSlide = !this.lGalleryOn;

        var delay = 0;

        if (isFirstSlide) {

            if (this.zoomFromOrigin && this.currentImageSize) {

                delay = this.settings.startAnimationDuration + 10;

            } else {

                delay = this.settings.backdropDuration + 10;

            }

        }

        if (!$currentSlide.hasClass('lg-loaded')) {

            if (videoInfo) {

                var _a = this.mediaContainerPosition, top_2 = _a.top, bottom = _a.bottom;

                var videoSize = utils.getSize(this.items[index], this.outer, top_2 + bottom, videoInfo && this.settings.videoMaxSize);

                lgVideoStyle = this.getVideoContStyle(videoSize);

            }

            if (iframe) {

                var markup = utils.getIframeMarkup(this.settings.iframeWidth, this.settings.iframeHeight, this.settings.iframeMaxWidth, this.settings.iframeMaxHeight, src, currentGalleryItem.iframeTitle);

                $currentSlide.prepend(markup);

            } else if (poster) {

                var dummyImg = '';

                var hasStartAnimation = isFirstSlide &&

                    this.zoomFromOrigin &&

                    this.currentImageSize;

                if (hasStartAnimation) {

                    dummyImg = this.getDummyImageContent($currentSlide, index, '');

                }

                var markup = utils.getVideoPosterMarkup(poster, dummyImg || '', lgVideoStyle, this.settings.strings['playVideo'], videoInfo);

                $currentSlide.prepend(markup);

            } else if (videoInfo) {

                var markup = "<div class=\"lg-video-cont \" style=\"" + lgVideoStyle + "\"></div>";

                $currentSlide.prepend(markup);

            } else {

                this.setImgMarkup(src, $currentSlide, index);

                if (srcset || sources) {

                    var $img = $currentSlide.find('.lg-object');

                    this.initPictureFill($img);

                }

            }

            if (poster || videoInfo) {

                this.LGel.trigger(lGEvents$1.hasVideo, {

                    index: index,

                    src: src,

                    html5Video: _html5Video,

                    hasPoster: !!poster,

                });

            }

            this.LGel.trigger(lGEvents$1.afterAppendSlide, {index: index});

            if (this.lGalleryOn &&

                this.settings.appendSubHtmlTo === '.lg-item') {

                this.addHtml(index);

            }

        }

        var _speed = 0;

        if (delay && !$LG(document.body).hasClass('lg-from-hash')) {

            _speed = delay;

        }

        if (this.isFirstSlideWithZoomAnimation()) {

            setTimeout(function () {

                $currentSlide

                    .removeClass('lg-start-end-progress lg-start-progress')

                    .removeAttr('style');

            }, this.settings.startAnimationDuration + 100);

            if (!$currentSlide.hasClass('lg-loaded')) {

                setTimeout(function () {

                    if (_this.getSlideType(currentGalleryItem) === 'image') {

                        var alt = currentGalleryItem.alt;

                        var altAttr = alt ? 'alt="' + alt + '"' : '';

                        $currentSlide

                            .find('.lg-img-wrap')

                            .append(utils.getImgMarkup(index, src, altAttr, srcset, sizes, currentGalleryItem.sources));

                        if (srcset || sources) {

                            var $img = $currentSlide.find('.lg-object');

                            _this.initPictureFill($img);

                        }

                    }

                    if (_this.getSlideType(currentGalleryItem) === 'image' ||

                        (_this.getSlideType(currentGalleryItem) === 'video' &&

                            poster)) {

                        _this.onLgObjectLoad($currentSlide, index, delay, _speed, true, false);

                        _this.onSlideObjectLoad($currentSlide, !!(videoInfo && videoInfo.html5 && !poster), function () {

                            _this.loadContentOnFirstSlideLoad(index, $currentSlide, _speed);

                        }, function () {

                            _this.loadContentOnFirstSlideLoad(index, $currentSlide, _speed);

                        });

                    }

                }, this.settings.startAnimationDuration + 100);

            }

        }

        $currentSlide.addClass('lg-loaded');

        if (!this.isFirstSlideWithZoomAnimation() ||

            (this.getSlideType(currentGalleryItem) === 'video' && !poster)) {

            this.onLgObjectLoad($currentSlide, index, delay, _speed, isFirstSlide, !!(videoInfo && videoInfo.html5 && !poster));

        }

        if ((!this.zoomFromOrigin || !this.currentImageSize) &&

            $currentSlide.hasClass('lg-complete_') &&

            !this.lGalleryOn) {

            setTimeout(function () {

                $currentSlide.addClass('lg-complete');

            }, this.settings.backdropDuration);

        }

        this.lGalleryOn = true;

        if (rec === true) {

            if (!$currentSlide.hasClass('lg-complete_')) {

                $currentSlide

                    .find('.lg-object')

                    .first()

                    .on('load.lg error.lg', function () {

                        _this.preload(index);

                    });

            } else {

                this.preload(index);

            }

        }

    };

    LightGallery.prototype.loadContentOnFirstSlideLoad = function (index, $currentSlide, speed) {

        var _this = this;

        setTimeout(function () {

            $currentSlide.find('.lg-dummy-img').remove();

            $currentSlide.removeClass('lg-first-slide');

            _this.outer.removeClass('lg-first-slide-loading');

            _this.isDummyImageRemoved = true;

            _this.preload(index);

        }, speed + 300);

    };

    LightGallery.prototype.getItemsToBeInsertedToDom = function (index, prevIndex, numberOfItems) {

        var _this = this;

        if (numberOfItems === void 0) {

            numberOfItems = 0;

        }

        var itemsToBeInsertedToDom = [];

        var possibleNumberOfItems = Math.max(numberOfItems, 3);

        possibleNumberOfItems = Math.min(possibleNumberOfItems, this.galleryItems.length);

        var prevIndexItem = "lg-item-" + this.lgId + "-" + prevIndex;

        if (this.galleryItems.length <= 3) {

            this.galleryItems.forEach(function (_element, index) {

                itemsToBeInsertedToDom.push("lg-item-" + _this.lgId + "-" + index);

            });

            return itemsToBeInsertedToDom;

        }

        if (index < (this.galleryItems.length - 1) / 2) {

            for (var idx = index; idx > index - possibleNumberOfItems / 2 && idx >= 0; idx--) {

                itemsToBeInsertedToDom.push("lg-item-" + this.lgId + "-" + idx);

            }

            var numberOfExistingItems = itemsToBeInsertedToDom.length;

            for (var idx = 0; idx < possibleNumberOfItems - numberOfExistingItems; idx++) {

                itemsToBeInsertedToDom.push("lg-item-" + this.lgId + "-" + (index + idx + 1));

            }

        } else {

            for (var idx = index; idx <= this.galleryItems.length - 1 &&

            idx < index + possibleNumberOfItems / 2; idx++) {

                itemsToBeInsertedToDom.push("lg-item-" + this.lgId + "-" + idx);

            }

            var numberOfExistingItems = itemsToBeInsertedToDom.length;

            for (var idx = 0; idx < possibleNumberOfItems - numberOfExistingItems; idx++) {

                itemsToBeInsertedToDom.push("lg-item-" + this.lgId + "-" + (index - idx - 1));

            }

        }

        if (this.settings.loop) {

            if (index === this.galleryItems.length - 1) {

                itemsToBeInsertedToDom.push("lg-item-" + this.lgId + "-" + 0);

            } else if (index === 0) {

                itemsToBeInsertedToDom.push("lg-item-" + this.lgId + "-" + (this.galleryItems.length - 1));

            }

        }

        if (itemsToBeInsertedToDom.indexOf(prevIndexItem) === -1) {

            itemsToBeInsertedToDom.push("lg-item-" + this.lgId + "-" + prevIndex);

        }

        return itemsToBeInsertedToDom;

    };

    LightGallery.prototype.organizeSlideItems = function (index, prevIndex) {

        var _this = this;

        var itemsToBeInsertedToDom = this.getItemsToBeInsertedToDom(index, prevIndex, this.settings.numberOfSlideItemsInDom);

        itemsToBeInsertedToDom.forEach(function (item) {

            if (_this.currentItemsInDom.indexOf(item) === -1) {

                _this.$inner.append("<div id=\"" + item + "\" class=\"lg-item\"></div>");

            }

        });

        this.currentItemsInDom.forEach(function (item) {

            if (itemsToBeInsertedToDom.indexOf(item) === -1) {

                $LG("#" + item).remove();

            }

        });

        return itemsToBeInsertedToDom;

    };

    LightGallery.prototype.getPreviousSlideIndex = function () {

        var prevIndex = 0;

        try {

            var currentItemId = this.outer

                .find('.lg-current')

                .first()

                .attr('id');

            prevIndex = parseInt(currentItemId.split('-')[3]) || 0;

        } catch (error) {

            prevIndex = 0;

        }

        return prevIndex;

    };

    LightGallery.prototype.setDownloadValue = function (index) {

        if (this.settings.download) {

            var currentGalleryItem = this.galleryItems[index];

            var hideDownloadBtn = currentGalleryItem.downloadUrl === false ||

                currentGalleryItem.downloadUrl === 'false';

            if (hideDownloadBtn) {

                this.outer.addClass('lg-hide-download');

            } else {

                var $download = this.getElementById('lg-download');

                this.outer.removeClass('lg-hide-download');

                $download.attr('href', currentGalleryItem.downloadUrl ||

                    currentGalleryItem.src);

                if (currentGalleryItem.download) {

                    $download.attr('download', currentGalleryItem.download);

                }

            }

        }

    };

    LightGallery.prototype.makeSlideAnimation = function (direction, currentSlideItem, previousSlideItem) {

        var _this = this;

        if (this.lGalleryOn) {

            previousSlideItem.addClass('lg-slide-progress');

        }

        setTimeout(function () {

            _this.outer.addClass('lg-no-trans');

            _this.outer

                .find('.lg-item')

                .removeClass('lg-prev-slide lg-next-slide');

            if (direction === 'prev') {

                currentSlideItem.addClass('lg-prev-slide');

                previousSlideItem.addClass('lg-next-slide');

            } else {

                currentSlideItem.addClass('lg-next-slide');

                previousSlideItem.addClass('lg-prev-slide');

            }

            setTimeout(function () {

                _this.outer.find('.lg-item').removeClass('lg-current');

                currentSlideItem.addClass('lg-current');

                _this.outer.removeClass('lg-no-trans');

            }, 50);

        }, this.lGalleryOn ? this.settings.slideDelay : 0);

    };

    LightGallery.prototype.slide = function (index, fromTouch, fromThumb, direction) {

        var _this = this;

        var prevIndex = this.getPreviousSlideIndex();

        this.currentItemsInDom = this.organizeSlideItems(index, prevIndex);

        if (this.lGalleryOn && prevIndex === index) {

            return;

        }

        var numberOfGalleryItems = this.galleryItems.length;

        if (!this.lgBusy) {

            if (this.settings.counter) {

                this.updateCurrentCounter(index);

            }

            var currentSlideItem = this.getSlideItem(index);

            var previousSlideItem_1 = this.getSlideItem(prevIndex);

            var currentGalleryItem = this.galleryItems[index];

            var videoInfo = currentGalleryItem.__slideVideoInfo;

            this.outer.attr('data-lg-slide-type', this.getSlideType(currentGalleryItem));

            this.setDownloadValue(index);

            if (videoInfo) {

                var _a = this.mediaContainerPosition, top_3 = _a.top, bottom = _a.bottom;

                var videoSize = utils.getSize(this.items[index], this.outer, top_3 + bottom, videoInfo && this.settings.videoMaxSize);

                this.resizeVideoSlide(index, videoSize);

            }

            this.LGel.trigger(lGEvents$1.beforeSlide, {

                prevIndex: prevIndex,

                index: index,

                fromTouch: !!fromTouch,

                fromThumb: !!fromThumb,

            });

            this.lgBusy = true;

            clearTimeout(this.hideBarTimeout);

            this.arrowDisable(index);

            if (!direction) {

                if (index < prevIndex) {

                    direction = 'prev';

                } else if (index > prevIndex) {

                    direction = 'next';

                }

            }

            if (!fromTouch) {

                this.makeSlideAnimation(direction, currentSlideItem, previousSlideItem_1);

            } else {

                this.outer

                    .find('.lg-item')

                    .removeClass('lg-prev-slide lg-current lg-next-slide');

                var touchPrev = void 0;

                var touchNext = void 0;

                if (numberOfGalleryItems > 2) {

                    touchPrev = index - 1;

                    touchNext = index + 1;

                    if (index === 0 && prevIndex === numberOfGalleryItems - 1) {

                        touchNext = 0;

                        touchPrev = numberOfGalleryItems - 1;

                    } else if (index === numberOfGalleryItems - 1 &&

                        prevIndex === 0) {

                        touchNext = 0;

                        touchPrev = numberOfGalleryItems - 1;

                    }

                } else {

                    touchPrev = 0;

                    touchNext = 1;

                }

                if (direction === 'prev') {

                    this.getSlideItem(touchNext).addClass('lg-next-slide');

                } else {

                    this.getSlideItem(touchPrev).addClass('lg-prev-slide');

                }

                currentSlideItem.addClass('lg-current');

            }

            if (!this.lGalleryOn) {

                this.loadContent(index, true);

            } else {

                setTimeout(function () {

                    _this.loadContent(index, true);

                    if (_this.settings.appendSubHtmlTo !== '.lg-item') {

                        _this.addHtml(index);

                    }

                }, this.settings.speed + 50 + (fromTouch ? 0 : this.settings.slideDelay));

            }

            setTimeout(function () {

                _this.lgBusy = false;

                previousSlideItem_1.removeClass('lg-slide-progress');

                _this.LGel.trigger(lGEvents$1.afterSlide, {

                    prevIndex: prevIndex,

                    index: index,

                    fromTouch: fromTouch,

                    fromThumb: fromThumb,

                });

            }, (this.lGalleryOn ? this.settings.speed + 100 : 100) + (fromTouch ? 0 : this.settings.slideDelay));

        }

        this.index = index;

    };

    LightGallery.prototype.updateCurrentCounter = function (index) {

        this.getElementById('lg-counter-current').html(index + 1 + '');

    };

    LightGallery.prototype.updateCounterTotal = function () {

        this.getElementById('lg-counter-all').html(this.galleryItems.length + '');

    };

    LightGallery.prototype.getSlideType = function (item) {

        if (item.__slideVideoInfo) {

            return 'video';

        } else if (item.iframe) {

            return 'iframe';

        } else {

            return 'image';

        }

    };

    LightGallery.prototype.touchMove = function (startCoords, endCoords, e) {

        var distanceX = endCoords.pageX - startCoords.pageX;

        var distanceY = endCoords.pageY - startCoords.pageY;

        var allowSwipe = false;

        if (this.swipeDirection) {

            allowSwipe = true;

        } else {

            if (Math.abs(distanceX) > 15) {

                this.swipeDirection = 'horizontal';

                allowSwipe = true;

            } else if (Math.abs(distanceY) > 15) {

                this.swipeDirection = 'vertical';

                allowSwipe = true;

            }

        }

        if (!allowSwipe) {

            return;

        }

        var $currentSlide = this.getSlideItem(this.index);

        if (this.swipeDirection === 'horizontal') {

            e === null || e === void 0 ? void 0 : e.preventDefault();

            this.outer.addClass('lg-dragging');

            this.setTranslate($currentSlide, distanceX, 0);

            var width = $currentSlide.get().offsetWidth;

            var slideWidthAmount = (width * 15) / 100;

            var gutter = slideWidthAmount - Math.abs((distanceX * 10) / 100);

            this.setTranslate(this.outer.find('.lg-prev-slide').first(), -width + distanceX - gutter, 0);

            this.setTranslate(this.outer.find('.lg-next-slide').first(), width + distanceX + gutter, 0);

        } else if (this.swipeDirection === 'vertical') {

            if (this.settings.swipeToClose) {

                e === null || e === void 0 ? void 0 : e.preventDefault();

                this.$container.addClass('lg-dragging-vertical');

                var opacity = 1 - Math.abs(distanceY) / window.innerHeight;

                this.$backdrop.css('opacity', opacity);

                var scale = 1 - Math.abs(distanceY) / (window.innerWidth * 2);

                this.setTranslate($currentSlide, 0, distanceY, scale, scale);

                if (Math.abs(distanceY) > 100) {

                    this.outer

                        .addClass('lg-hide-items')

                        .removeClass('lg-components-open');

                }

            }

        }

    };

    LightGallery.prototype.touchEnd = function (endCoords, startCoords, event) {

        var _this = this;

        var distance;

        if (this.settings.mode !== 'lg-slide') {

            this.outer.addClass('lg-slide');

        }

        setTimeout(function () {

            _this.$container.removeClass('lg-dragging-vertical');

            _this.outer

                .removeClass('lg-dragging lg-hide-items')

                .addClass('lg-components-open');

            var triggerClick = true;

            if (_this.swipeDirection === 'horizontal') {

                distance = endCoords.pageX - startCoords.pageX;

                var distanceAbs = Math.abs(endCoords.pageX - startCoords.pageX);

                if (distance < 0 &&

                    distanceAbs > _this.settings.swipeThreshold) {

                    _this.goToNextSlide(true);

                    triggerClick = false;

                } else if (distance > 0 &&

                    distanceAbs > _this.settings.swipeThreshold) {

                    _this.goToPrevSlide(true);

                    triggerClick = false;

                }

            } else if (_this.swipeDirection === 'vertical') {

                distance = Math.abs(endCoords.pageY - startCoords.pageY);

                if (_this.settings.closable &&

                    _this.settings.swipeToClose &&

                    distance > 100) {

                    _this.closeGallery();

                    return;

                } else {

                    _this.$backdrop.css('opacity', 1);

                }

            }

            _this.outer.find('.lg-item').removeAttr('style');

            if (triggerClick &&

                Math.abs(endCoords.pageX - startCoords.pageX) < 5) {

                var target = $LG(event.target);

                if (_this.isPosterElement(target)) {

                    _this.LGel.trigger(lGEvents$1.posterClick);

                }

            }

            _this.swipeDirection = undefined;

        });

        setTimeout(function () {

            if (!_this.outer.hasClass('lg-dragging') &&

                _this.settings.mode !== 'lg-slide') {

                _this.outer.removeClass('lg-slide');

            }

        }, this.settings.speed + 100);

    };

    LightGallery.prototype.enableSwipe = function () {

        var _this = this;

        var startCoords = {};

        var endCoords = {};

        var isMoved = false;

        var isSwiping = false;

        if (this.settings.enableSwipe) {

            this.$inner.on('touchstart.lg', function (e) {

                _this.dragOrSwipeEnabled = true;

                var $item = _this.getSlideItem(_this.index);

                if (($LG(e.target).hasClass('lg-item') ||

                        $item.get().contains(e.target)) &&

                    !_this.outer.hasClass('lg-zoomed') &&

                    !_this.lgBusy &&

                    e.touches.length === 1) {

                    isSwiping = true;

                    _this.touchAction = 'swipe';

                    _this.manageSwipeClass();

                    startCoords = {

                        pageX: e.touches[0].pageX,

                        pageY: e.touches[0].pageY,

                    };

                }

            });

            this.$inner.on('touchmove.lg', function (e) {

                if (isSwiping &&

                    _this.touchAction === 'swipe' &&

                    e.touches.length === 1) {

                    endCoords = {

                        pageX: e.touches[0].pageX,

                        pageY: e.touches[0].pageY,

                    };

                    _this.touchMove(startCoords, endCoords, e);

                    isMoved = true;

                }

            });

            this.$inner.on('touchend.lg', function (event) {

                if (_this.touchAction === 'swipe') {

                    if (isMoved) {

                        isMoved = false;

                        _this.touchEnd(endCoords, startCoords, event);

                    } else if (isSwiping) {

                        var target = $LG(event.target);

                        if (_this.isPosterElement(target)) {

                            _this.LGel.trigger(lGEvents$1.posterClick);

                        }

                    }

                    _this.touchAction = undefined;

                    isSwiping = false;

                }

            });

        }

    };

    LightGallery.prototype.enableDrag = function () {

        var _this = this;

        var startCoords = {};

        var endCoords = {};

        var isDraging = false;

        var isMoved = false;

        if (this.settings.enableDrag) {

            this.outer.on('mousedown.lg', function (e) {

                _this.dragOrSwipeEnabled = true;

                var $item = _this.getSlideItem(_this.index);

                if ($LG(e.target).hasClass('lg-item') ||

                    $item.get().contains(e.target)) {

                    if (!_this.outer.hasClass('lg-zoomed') && !_this.lgBusy) {

                        e.preventDefault();

                        if (!_this.lgBusy) {

                            _this.manageSwipeClass();

                            startCoords = {

                                pageX: e.pageX,

                                pageY: e.pageY,

                            };

                            isDraging = true;

                            _this.outer.get().scrollLeft += 1;

                            _this.outer.get().scrollLeft -= 1;

                            _this.outer

                                .removeClass('lg-grab')

                                .addClass('lg-grabbing');

                            _this.LGel.trigger(lGEvents$1.dragStart);

                        }

                    }

                }

            });

            $LG(window).on("mousemove.lg.global" + this.lgId, function (e) {

                if (isDraging && _this.lgOpened) {

                    isMoved = true;

                    endCoords = {

                        pageX: e.pageX,

                        pageY: e.pageY,

                    };

                    _this.touchMove(startCoords, endCoords);

                    _this.LGel.trigger(lGEvents$1.dragMove);

                }

            });

            $LG(window).on("mouseup.lg.global" + this.lgId, function (event) {

                if (!_this.lgOpened) {

                    return;

                }

                var target = $LG(event.target);

                if (isMoved) {

                    isMoved = false;

                    _this.touchEnd(endCoords, startCoords, event);

                    _this.LGel.trigger(lGEvents$1.dragEnd);

                } else if (_this.isPosterElement(target)) {

                    _this.LGel.trigger(lGEvents$1.posterClick);

                }

                if (isDraging) {

                    isDraging = false;

                    _this.outer.removeClass('lg-grabbing').addClass('lg-grab');

                }

            });

        }

    };

    LightGallery.prototype.triggerPosterClick = function () {

        var _this = this;

        this.$inner.on('click.lg', function (event) {

            if (!_this.dragOrSwipeEnabled &&

                _this.isPosterElement($LG(event.target))) {

                _this.LGel.trigger(lGEvents$1.posterClick);

            }

        });

    };

    LightGallery.prototype.manageSwipeClass = function () {

        var _touchNext = this.index + 1;

        var _touchPrev = this.index - 1;

        if (this.settings.loop && this.galleryItems.length > 2) {

            if (this.index === 0) {

                _touchPrev = this.galleryItems.length - 1;

            } else if (this.index === this.galleryItems.length - 1) {

                _touchNext = 0;

            }

        }

        this.outer.find('.lg-item').removeClass('lg-next-slide lg-prev-slide');

        if (_touchPrev > -1) {

            this.getSlideItem(_touchPrev).addClass('lg-prev-slide');

        }

        this.getSlideItem(_touchNext).addClass('lg-next-slide');

    };

    LightGallery.prototype.goToNextSlide = function (fromTouch) {

        var _this = this;

        var _loop = this.settings.loop;

        if (fromTouch && this.galleryItems.length < 3) {

            _loop = false;

        }

        if (!this.lgBusy) {

            if (this.index + 1 < this.galleryItems.length) {

                this.index++;

                this.LGel.trigger(lGEvents$1.beforeNextSlide, {

                    index: this.index,

                });

                this.slide(this.index, !!fromTouch, false, 'next');

            } else {

                if (_loop) {

                    this.index = 0;

                    this.LGel.trigger(lGEvents$1.beforeNextSlide, {

                        index: this.index,

                    });

                    this.slide(this.index, !!fromTouch, false, 'next');

                } else if (this.settings.slideEndAnimation && !fromTouch) {

                    this.outer.addClass('lg-right-end');

                    setTimeout(function () {

                        _this.outer.removeClass('lg-right-end');

                    }, 400);

                }

            }

        }

    };

    LightGallery.prototype.goToPrevSlide = function (fromTouch) {

        var _this = this;

        var _loop = this.settings.loop;

        if (fromTouch && this.galleryItems.length < 3) {

            _loop = false;

        }

        if (!this.lgBusy) {

            if (this.index > 0) {

                this.index--;

                this.LGel.trigger(lGEvents$1.beforePrevSlide, {

                    index: this.index,

                    fromTouch: fromTouch,

                });

                this.slide(this.index, !!fromTouch, false, 'prev');

            } else {

                if (_loop) {

                    this.index = this.galleryItems.length - 1;

                    this.LGel.trigger(lGEvents$1.beforePrevSlide, {

                        index: this.index,

                        fromTouch: fromTouch,

                    });

                    this.slide(this.index, !!fromTouch, false, 'prev');

                } else if (this.settings.slideEndAnimation && !fromTouch) {

                    this.outer.addClass('lg-left-end');

                    setTimeout(function () {

                        _this.outer.removeClass('lg-left-end');

                    }, 400);

                }

            }

        }

    };

    LightGallery.prototype.keyPress = function () {

        var _this = this;

        $LG(window).on("keydown.lg.global" + this.lgId, function (e) {

            if (_this.lgOpened &&

                _this.settings.escKey === true &&

                e.keyCode === 27) {

                e.preventDefault();

                if (_this.settings.allowMediaOverlap &&

                    _this.outer.hasClass('lg-can-toggle') &&

                    _this.outer.hasClass('lg-components-open')) {

                    _this.outer.removeClass('lg-components-open');

                } else {

                    _this.closeGallery();

                }

            }

            if (_this.lgOpened && _this.galleryItems.length > 1) {

                if (e.keyCode === 37) {

                    e.preventDefault();

                    _this.goToPrevSlide();

                }

                if (e.keyCode === 39) {

                    e.preventDefault();

                    _this.goToNextSlide();

                }

            }

        });

    };

    LightGallery.prototype.arrow = function () {

        var _this = this;

        this.getElementById('lg-prev').on('click.lg', function () {

            _this.goToPrevSlide();

        });

        this.getElementById('lg-next').on('click.lg', function () {

            _this.goToNextSlide();

        });

    };

    LightGallery.prototype.arrowDisable = function (index) {

        if (!this.settings.loop && this.settings.hideControlOnEnd) {

            var $prev = this.getElementById('lg-prev');

            var $next = this.getElementById('lg-next');

            if (index + 1 === this.galleryItems.length) {

                $next.attr('disabled', 'disabled').addClass('disabled');

            } else {

                $next.removeAttr('disabled').removeClass('disabled');

            }

            if (index === 0) {

                $prev.attr('disabled', 'disabled').addClass('disabled');

            } else {

                $prev.removeAttr('disabled').removeClass('disabled');

            }

        }

    };

    LightGallery.prototype.setTranslate = function ($el, xValue, yValue, scaleX, scaleY) {

        if (scaleX === void 0) {

            scaleX = 1;

        }

        if (scaleY === void 0) {

            scaleY = 1;

        }

        $el.css('transform', 'translate3d(' +

            xValue +

            'px, ' +

            yValue +

            'px, 0px) scale3d(' +

            scaleX +

            ', ' +

            scaleY +

            ', 1)');

    };

    LightGallery.prototype.mousewheel = function () {

        var _this = this;

        var lastCall = 0;

        this.outer.on('wheel.lg', function (e) {

            if (!e.deltaY || _this.galleryItems.length < 2) {

                return;

            }

            e.preventDefault();

            var now = new Date().getTime();

            if (now - lastCall < 1000) {

                return;

            }

            lastCall = now;

            if (e.deltaY > 0) {

                _this.goToNextSlide();

            } else if (e.deltaY < 0) {

                _this.goToPrevSlide();

            }

        });

    };

    LightGallery.prototype.isSlideElement = function (target) {

        return (target.hasClass('lg-outer') ||

            target.hasClass('lg-item') ||

            target.hasClass('lg-img-wrap'));

    };

    LightGallery.prototype.isPosterElement = function (target) {

        var playButton = this.getSlideItem(this.index)

            .find('.lg-video-play-button')

            .get();

        return (target.hasClass('lg-video-poster') ||

            target.hasClass('lg-video-play-button') ||

            (playButton && playButton.contains(target.get())));

    };

    LightGallery.prototype.toggleMaximize = function () {

        var _this = this;

        this.getElementById('lg-maximize').on('click.lg', function () {

            _this.$container.toggleClass('lg-inline');

            _this.refreshOnResize();

        });

    };

    LightGallery.prototype.invalidateItems = function () {

        for (var index = 0; index < this.items.length; index++) {

            var element = this.items[index];

            var $element = $LG(element);

            $element.off("click.lgcustom-item-" + $element.attr('data-lg-id'));

        }

    };

    LightGallery.prototype.trapFocus = function () {

        var _this = this;

        this.$container.get().focus({

            preventScroll: true,

        });

        $LG(window).on("keydown.lg.global" + this.lgId, function (e) {

            if (!_this.lgOpened) {

                return;

            }

            var isTabPressed = e.key === 'Tab' || e.keyCode === 9;

            if (!isTabPressed) {

                return;

            }

            var focusableEls = utils.getFocusableElements(_this.$container.get());

            var firstFocusableEl = focusableEls[0];

            var lastFocusableEl = focusableEls[focusableEls.length - 1];

            if (e.shiftKey) {

                if (document.activeElement === firstFocusableEl) {

                    lastFocusableEl.focus();

                    e.preventDefault();

                }

            } else {

                if (document.activeElement === lastFocusableEl) {

                    firstFocusableEl.focus();

                    e.preventDefault();

                }

            }

        });

    };

    LightGallery.prototype.manageCloseGallery = function () {

        var _this = this;

        if (!this.settings.closable)

            return;

        var mousedown = false;

        this.getElementById('lg-close').on('click.lg', function () {

            _this.closeGallery();

        });

        if (this.settings.closeOnTap) {

            this.outer.on('mousedown.lg', function (e) {

                var target = $LG(e.target);

                if (_this.isSlideElement(target)) {

                    mousedown = true;

                } else {

                    mousedown = false;

                }

            });

            this.outer.on('mousemove.lg', function () {

                mousedown = false;

            });

            this.outer.on('mouseup.lg', function (e) {

                var target = $LG(e.target);

                if (_this.isSlideElement(target) && mousedown) {

                    if (!_this.outer.hasClass('lg-dragging')) {

                        _this.closeGallery();

                    }

                }

            });

        }

    };

    LightGallery.prototype.closeGallery = function (force) {

        var _this = this;

        if (!this.lgOpened || (!this.settings.closable && !force)) {

            return 0;

        }

        this.LGel.trigger(lGEvents$1.beforeClose);

        if (this.settings.resetScrollPosition && !this.settings.hideScrollbar) {

            $LG(window).scrollTop(this.prevScrollTop);

        }

        var currentItem = this.items[this.index];

        var transform;

        if (this.zoomFromOrigin && currentItem) {

            var _a = this.mediaContainerPosition, top_4 = _a.top, bottom = _a.bottom;

            var _b = this.galleryItems[this.index], __slideVideoInfo = _b.__slideVideoInfo, poster = _b.poster;

            var imageSize = utils.getSize(currentItem, this.outer, top_4 + bottom, __slideVideoInfo && poster && this.settings.videoMaxSize);

            transform = utils.getTransform(currentItem, this.outer, top_4, bottom, imageSize);

        }

        if (this.zoomFromOrigin && transform) {

            this.outer.addClass('lg-closing lg-zoom-from-image');

            this.getSlideItem(this.index)

                .addClass('lg-start-end-progress')

                .css('transition-duration', this.settings.startAnimationDuration + 'ms')

                .css('transform', transform);

        } else {

            this.outer.addClass('lg-hide-items');

            this.outer.removeClass('lg-zoom-from-image');

        }

        this.destroyModules();

        this.lGalleryOn = false;

        this.isDummyImageRemoved = false;

        this.zoomFromOrigin = this.settings.zoomFromOrigin;

        clearTimeout(this.hideBarTimeout);

        this.hideBarTimeout = false;

        $LG('html').removeClass('lg-on');

        this.outer.removeClass('lg-visible lg-components-open');

        this.$backdrop.removeClass('in').css('opacity', 0);

        var removeTimeout = this.zoomFromOrigin && transform

            ? Math.max(this.settings.startAnimationDuration, this.settings.backdropDuration)

            : this.settings.backdropDuration;

        this.$container.removeClass('lg-show-in');

        setTimeout(function () {

            if (_this.zoomFromOrigin && transform) {

                _this.outer.removeClass('lg-zoom-from-image');

            }

            _this.$container.removeClass('lg-show');

            _this.resetScrollBar();

            _this.$backdrop

                .removeAttr('style')

                .css('transition-duration', _this.settings.backdropDuration + 'ms');

            _this.outer.removeClass("lg-closing " + _this.settings.startClass);

            _this.getSlideItem(_this.index).removeClass('lg-start-end-progress');

            _this.$inner.empty();

            if (_this.lgOpened) {

                _this.LGel.trigger(lGEvents$1.afterClose, {

                    instance: _this,

                });

            }

            if (_this.$container.get()) {

                _this.$container.get().blur();

            }

            _this.lgOpened = false;

        }, removeTimeout + 100);

        return removeTimeout + 100;

    };

    LightGallery.prototype.initModules = function () {

        this.plugins.forEach(function (module) {

            try {

                module.init();

            } catch (err) {

                console.warn("lightGallery:- make sure lightGallery module is properly initiated");

            }

        });

    };

    LightGallery.prototype.destroyModules = function (destroy) {

        this.plugins.forEach(function (module) {

            try {

                if (destroy) {

                    module.destroy();

                } else {

                    module.closeGallery && module.closeGallery();

                }

            } catch (err) {

                console.warn("lightGallery:- make sure lightGallery module is properly destroyed");

            }

        });

    };

    LightGallery.prototype.refresh = function (galleryItems) {

        if (!this.settings.dynamic) {

            this.invalidateItems();

        }

        if (galleryItems) {

            this.galleryItems = galleryItems;

        } else {

            this.galleryItems = this.getItems();

        }

        this.updateControls();

        this.openGalleryOnItemClick();

        this.LGel.trigger(lGEvents$1.updateSlides);

    };

    LightGallery.prototype.updateControls = function () {

        this.addSlideVideoInfo(this.galleryItems);

        this.updateCounterTotal();

        this.manageSingleSlideClassName();

    };

    LightGallery.prototype.destroyGallery = function () {

        this.destroyModules(true);

        if (!this.settings.dynamic) {

            this.invalidateItems();

        }

        $LG(window).off(".lg.global" + this.lgId);

        this.LGel.off('.lg');

        this.$container.remove();

    };

    LightGallery.prototype.destroy = function () {

        var closeTimeout = this.closeGallery(true);

        if (closeTimeout) {

            setTimeout(this.destroyGallery.bind(this), closeTimeout);

        } else {

            this.destroyGallery();

        }

        return closeTimeout;

    };

    return LightGallery;

}());



function lightGallery(el, options) {

    return new LightGallery(el, options);

}





var __assign = function () {

    __assign = Object.assign || function __assign(t) {

        for (var s, i = 1, n = arguments.length; i < n; i++) {

            s = arguments[i];

            for (var p in s) if (Object.prototype.hasOwnProperty.call(s, p)) t[p] = s[p];

        }

        return t;

    };

    return __assign.apply(this, arguments);

};



var videoSettings = {

    autoplayFirstVideo: true,

    youTubePlayerParams: false,

    vimeoPlayerParams: false,

    wistiaPlayerParams: false,

    gotoNextSlideOnVideoEnd: true,

    autoplayVideoOnSlide: false,

    videojs: false,

    videojsTheme: '',

    videojsOptions: {},

};





var lGEvents = {

    afterAppendSlide: 'lgAfterAppendSlide',

    init: 'lgInit',

    hasVideo: 'lgHasVideo',

    containerResize: 'lgContainerResize',

    updateSlides: 'lgUpdateSlides',

    afterAppendSubHtml: 'lgAfterAppendSubHtml',

    beforeOpen: 'lgBeforeOpen',

    afterOpen: 'lgAfterOpen',

    slideItemLoad: 'lgSlideItemLoad',

    beforeSlide: 'lgBeforeSlide',

    afterSlide: 'lgAfterSlide',

    posterClick: 'lgPosterClick',

    dragStart: 'lgDragStart',

    dragMove: 'lgDragMove',

    dragEnd: 'lgDragEnd',

    beforeNextSlide: 'lgBeforeNextSlide',

    beforePrevSlide: 'lgBeforePrevSlide',

    beforeClose: 'lgBeforeClose',

    afterClose: 'lgAfterClose',

    rotateLeft: 'lgRotateLeft',

    rotateRight: 'lgRotateRight',

    flipHorizontal: 'lgFlipHorizontal',

    flipVertical: 'lgFlipVertical',

    autoplay: 'lgAutoplay',

    autoplayStart: 'lgAutoplayStart',

    autoplayStop: 'lgAutoplayStop',

};



var param = function (obj) {

    return Object.keys(obj)

        .map(function (k) {

            return encodeURIComponent(k) + '=' + encodeURIComponent(obj[k]);

        })

        .join('&');

};

var paramsToObject = function (url) {

    var paramas = url

        .slice(1)

        .split('&')

        .map(function (p) {

            return p.split('=');

        })

        .reduce(function (obj, pair) {

            var _a = pair.map(decodeURIComponent), key = _a[0], value = _a[1];

            obj[key] = value;

            return obj;

        }, {});

    return paramas;

};

var getYouTubeParams = function (videoInfo, youTubePlayerParamsSettings) {

    if (!videoInfo.youtube)

        return '';

    var slideUrlParams = videoInfo.youtube[2]

        ? paramsToObject(videoInfo.youtube[2])

        : '';

    var defaultYouTubePlayerParams = {

        wmode: 'opaque',

        autoplay: 0,

        mute: 1,

        enablejsapi: 1,

    };

    var playerParamsSettings = youTubePlayerParamsSettings || {};

    var youTubePlayerParams = __assign(__assign(__assign({}, defaultYouTubePlayerParams), playerParamsSettings), slideUrlParams);

    var youTubeParams = "?" + param(youTubePlayerParams);

    return youTubeParams;

};

var isYouTubeNoCookie = function (url) {

    return url.includes('youtube-nocookie.com');

};

var getVimeoURLParams = function (defaultParams, videoInfo) {

    if (!videoInfo || !videoInfo.vimeo)

        return '';

    var urlParams = videoInfo.vimeo[2] || '';

    var defaultPlayerParams = defaultParams && Object.keys(defaultParams).length !== 0

        ? '&' + param(defaultParams)

        : '';

    var urlWithHash = videoInfo.vimeo[0].split('/').pop() || '';

    var urlWithHashWithParams = urlWithHash.split('?')[0] || '';

    var hash = urlWithHashWithParams.split('#')[0];

    var isPrivate = videoInfo.vimeo[1] !== hash;

    if (isPrivate) {

        urlParams = urlParams.replace("/" + hash, '');

    }

    urlParams =

        urlParams[0] == '?' ? '&' + urlParams.slice(1) : urlParams || '';

    var vimeoPlayerParams = "?autoplay=0&muted=1" + (isPrivate ? "&h=" + hash : '') + defaultPlayerParams + urlParams;

    return vimeoPlayerParams;

};





var Video = (function () {

    function Video(instance) {

        this.core = instance;

        this.settings = __assign(__assign({}, videoSettings), this.core.settings);

        return this;

    }



    Video.prototype.init = function () {

        var _this = this;

        this.core.LGel.on(lGEvents.hasVideo + ".video", this.onHasVideo.bind(this));

        this.core.LGel.on(lGEvents.posterClick + ".video", function () {

            var $el = _this.core.getSlideItem(_this.core.index);

            _this.loadVideoOnPosterClick($el);

        });

        this.core.LGel.on(lGEvents.slideItemLoad + ".video", this.onSlideItemLoad.bind(this));

        this.core.LGel.on(lGEvents.beforeSlide + ".video", this.onBeforeSlide.bind(this));

        this.core.LGel.on(lGEvents.afterSlide + ".video", this.onAfterSlide.bind(this));

    };

    Video.prototype.onSlideItemLoad = function (event) {

        var _this = this;

        var _a = event.detail, isFirstSlide = _a.isFirstSlide, index = _a.index;

        if (this.settings.autoplayFirstVideo &&

            isFirstSlide &&

            index === this.core.index) {

            setTimeout(function () {

                _this.loadAndPlayVideo(index);

            }, 200);

        }

        if (!isFirstSlide &&

            this.settings.autoplayVideoOnSlide &&

            index === this.core.index) {

            this.loadAndPlayVideo(index);

        }

    };

    Video.prototype.onHasVideo = function (event) {

        var _a = event.detail, index = _a.index, src = _a.src, html5Video = _a.html5Video, hasPoster = _a.hasPoster;

        if (!hasPoster) {

            this.appendVideos(this.core.getSlideItem(index), {

                src: src,

                addClass: 'lg-object',

                index: index,

                html5Video: html5Video,

            });

            this.gotoNextSlideOnVideoEnd(src, index);

        }

    };

    Video.prototype.onBeforeSlide = function (event) {

        if (this.core.lGalleryOn) {

            var prevIndex = event.detail.prevIndex;

            this.pauseVideo(prevIndex);

        }

    };

    Video.prototype.onAfterSlide = function (event) {

        var _this = this;

        var _a = event.detail, index = _a.index, prevIndex = _a.prevIndex;

        var $slide = this.core.getSlideItem(index);

        if (this.settings.autoplayVideoOnSlide && index !== prevIndex) {

            if ($slide.hasClass('lg-complete')) {

                setTimeout(function () {

                    _this.loadAndPlayVideo(index);

                }, 100);

            }

        }

    };

    Video.prototype.loadAndPlayVideo = function (index) {

        var $slide = this.core.getSlideItem(index);

        var currentGalleryItem = this.core.galleryItems[index];

        if (currentGalleryItem.poster) {

            this.loadVideoOnPosterClick($slide, true);

        } else {

            this.playVideo(index);

        }

    };

    Video.prototype.playVideo = function (index) {

        this.controlVideo(index, 'play');

    };

    Video.prototype.pauseVideo = function (index) {

        this.controlVideo(index, 'pause');

    };

    Video.prototype.getVideoHtml = function (src, addClass, index, html5Video) {

        var video = '';

        var videoInfo = this.core.galleryItems[index]

            .__slideVideoInfo || {};

        var currentGalleryItem = this.core.galleryItems[index];

        var videoTitle = currentGalleryItem.title || currentGalleryItem.alt;

        videoTitle = videoTitle ? 'title="' + videoTitle + '"' : '';

        var commonIframeProps = "allowtransparency=\"true\"\n            frameborder=\"0\"\n            scrolling=\"no\"\n            allowfullscreen\n            mozallowfullscreen\n            webkitallowfullscreen\n            oallowfullscreen\n            msallowfullscreen";

        if (videoInfo.youtube) {

            var videoId = 'lg-youtube' + index;

            var youTubeParams = getYouTubeParams(videoInfo, this.settings.youTubePlayerParams);

            var isYouTubeNoCookieURL = isYouTubeNoCookie(src);

            var youtubeURL = isYouTubeNoCookieURL

                ? '//www.youtube-nocookie.com/'

                : '//www.youtube.com/';

            video = "<iframe allow=\"autoplay\" id=" + videoId + " class=\"lg-video-object lg-youtube " + addClass + "\" " + videoTitle + " src=\"" + youtubeURL + "embed/" + (videoInfo.youtube[1] + youTubeParams) + "\" " + commonIframeProps + "></iframe>";

        } else if (videoInfo.vimeo) {

            var videoId = 'lg-vimeo' + index;

            var playerParams = getVimeoURLParams(this.settings.vimeoPlayerParams, videoInfo);

            video = "<iframe allow=\"autoplay\" id=" + videoId + " class=\"lg-video-object lg-vimeo " + addClass + "\" " + videoTitle + " src=\"//player.vimeo.com/video/" + (videoInfo.vimeo[1] + playerParams) + "\" " + commonIframeProps + "></iframe>";

        } else if (videoInfo.wistia) {

            var wistiaId = 'lg-wistia' + index;

            var playerParams = param(this.settings.wistiaPlayerParams);

            playerParams = playerParams ? '?' + playerParams : '';

            video = "<iframe allow=\"autoplay\" id=\"" + wistiaId + "\" src=\"//fast.wistia.net/embed/iframe/" + (videoInfo.wistia[4] + playerParams) + "\" " + videoTitle + " class=\"wistia_embed lg-video-object lg-wistia " + addClass + "\" name=\"wistia_embed\" " + commonIframeProps + "></iframe>";

        } else if (videoInfo.html5) {

            var html5VideoMarkup = '';

            for (var i = 0; i < html5Video.source.length; i++) {

                html5VideoMarkup += "<source src=\"" + html5Video.source[i].src + "\" type=\"" + html5Video.source[i].type + "\">";

            }

            if (html5Video.tracks) {

                var _loop_1 = function (i) {

                    var trackAttributes = '';

                    var track = html5Video.tracks[i];

                    Object.keys(track || {}).forEach(function (key) {

                        trackAttributes += key + "=\"" + track[key] + "\" ";

                    });

                    html5VideoMarkup += "<track " + trackAttributes + ">";

                };

                for (var i = 0; i < html5Video.tracks.length; i++) {

                    _loop_1(i);

                }

            }

            var html5VideoAttrs_1 = '';

            var videoAttributes_1 = html5Video.attributes || {};

            Object.keys(videoAttributes_1 || {}).forEach(function (key) {

                html5VideoAttrs_1 += key + "=\"" + videoAttributes_1[key] + "\" ";

            });

            video = "<video class=\"lg-video-object lg-html5 " + (this.settings.videojs && this.settings.videojsTheme

                ? this.settings.videojsTheme + ' '

                : '') + " " + (this.settings.videojs ? ' video-js' : '') + "\" " + html5VideoAttrs_1 + ">\n                " + html5VideoMarkup + "\n                Your browser does not support HTML5 video.\n            </video>";

        }

        return video;

    };

    Video.prototype.appendVideos = function (el, videoParams) {

        var _a;

        var videoHtml = this.getVideoHtml(videoParams.src, videoParams.addClass, videoParams.index, videoParams.html5Video);

        el.find('.lg-video-cont').append(videoHtml);

        var $videoElement = el.find('.lg-video-object').first();

        if (videoParams.html5Video) {

            $videoElement.on('mousedown.lg.video', function (e) {

                e.stopPropagation();

            });

        }

        if (this.settings.videojs && ((_a = this.core.galleryItems[videoParams.index].__slideVideoInfo) === null || _a === void 0 ? void 0 : _a.html5)) {

            try {

                return videojs($videoElement.get(), this.settings.videojsOptions);

            } catch (e) {

                console.error('lightGallery:- Make sure you have included videojs');

            }

        }

    };

    Video.prototype.gotoNextSlideOnVideoEnd = function (src, index) {

        var _this = this;

        var $videoElement = this.core

            .getSlideItem(index)

            .find('.lg-video-object')

            .first();

        var videoInfo = this.core.galleryItems[index].__slideVideoInfo || {};

        if (this.settings.gotoNextSlideOnVideoEnd) {

            if (videoInfo.html5) {

                $videoElement.on('ended', function () {

                    _this.core.goToNextSlide();

                });

            } else if (videoInfo.vimeo) {

                try {

                    new Vimeo.Player($videoElement.get()).on('ended', function () {

                        _this.core.goToNextSlide();

                    });

                } catch (e) {

                    console.error('lightGallery:- Make sure you have included //github.com/vimeo/player.js');

                }

            } else if (videoInfo.wistia) {

                try {

                    window._wq = window._wq || [];

                    window._wq.push({

                        id: $videoElement.attr('id'),

                        onReady: function (video) {

                            video.bind('end', function () {

                                _this.core.goToNextSlide();

                            });

                        },

                    });

                } catch (e) {

                    console.error('lightGallery:- Make sure you have included //fast.wistia.com/assets/external/E-v1.js');

                }

            }

        }

    };

    Video.prototype.controlVideo = function (index, action) {

        var $videoElement = this.core

            .getSlideItem(index)

            .find('.lg-video-object')

            .first();

        var videoInfo = this.core.galleryItems[index].__slideVideoInfo || {};

        if (!$videoElement.get())

            return;

        if (videoInfo.youtube) {

            try {

                $videoElement.get().contentWindow.postMessage("{\"event\":\"command\",\"func\":\"" + action + "Video\",\"args\":\"\"}", '*');

            } catch (e) {

                console.error("lightGallery:- " + e);

            }

        } else if (videoInfo.vimeo) {

            try {

                new Vimeo.Player($videoElement.get())[action]();

            } catch (e) {

                console.error('lightGallery:- Make sure you have included //github.com/vimeo/player.js');

            }

        } else if (videoInfo.html5) {

            if (this.settings.videojs) {

                try {

                    videojs($videoElement.get())[action]();

                } catch (e) {

                    console.error('lightGallery:- Make sure you have included videojs');

                }

            } else {

                $videoElement.get()[action]();

            }

        } else if (videoInfo.wistia) {

            try {

                window._wq = window._wq || [];

                window._wq.push({

                    id: $videoElement.attr('id'),

                    onReady: function (video) {

                        video[action]();

                    },

                });

            } catch (e) {

                console.error('lightGallery:- Make sure you have included //fast.wistia.com/assets/external/E-v1.js');

            }

        }

    };

    Video.prototype.loadVideoOnPosterClick = function ($el, forcePlay) {

        var _this = this;

        if (!$el.hasClass('lg-video-loaded')) {

            if (!$el.hasClass('lg-has-video')) {

                $el.addClass('lg-has-video');

                var _html = void 0;

                var _src = this.core.galleryItems[this.core.index].src;

                var video = this.core.galleryItems[this.core.index].video;

                if (video) {

                    _html =

                        typeof video === 'string' ? JSON.parse(video) : video;

                }

                var videoJsPlayer_1 = this.appendVideos($el, {

                    src: _src,

                    addClass: '',

                    index: this.core.index,

                    html5Video: _html,

                });

                this.gotoNextSlideOnVideoEnd(_src, this.core.index);

                var $tempImg = $el.find('.lg-object').first().get();

                $el.find('.lg-video-cont').first().append($tempImg);

                $el.addClass('lg-video-loading');

                videoJsPlayer_1 &&

                videoJsPlayer_1.ready(function () {

                    videoJsPlayer_1.on('loadedmetadata', function () {

                        _this.onVideoLoadAfterPosterClick($el, _this.core.index);

                    });

                });

                $el.find('.lg-video-object')

                    .first()

                    .on('load.lg error.lg loadedmetadata.lg', function () {

                        setTimeout(function () {

                            _this.onVideoLoadAfterPosterClick($el, _this.core.index);

                        }, 50);

                    });

            } else {

                this.playVideo(this.core.index);

            }

        } else if (forcePlay) {

            this.playVideo(this.core.index);

        }

    };

    Video.prototype.onVideoLoadAfterPosterClick = function ($el, index) {

        $el.addClass('lg-video-loaded');

        this.playVideo(index);

    };

    Video.prototype.destroy = function () {

        this.core.LGel.off('.lg.video');

        this.core.LGel.off('.video');

    };

    return Video;

}());



function videoGallery() {

    const galleries = document.querySelectorAll('[data-gallery]');

    if (galleries.length) {

        galleries.forEach(gallery => {

            lightGallery(gallery, {

                plugins: [Video],

                licenseKey: '7EC452A9-0CFD441C-BD984C7C-17C8456E',

                speed: 500,

                mobileSettings: {

                    controls: false,

                    showCloseIcon: true,

                },

                download: false,

            });

        });

    }

}



class Main {



    constructor() {

        this._initialize();

    }



    _initialize() {

        this._header();

        this._menu();

        this._lazy();

        this._tabs();

        this._maska();

        this._gallery();

        this._modal();

    }



    _header() {

        const header = document.querySelector('.header__inner');

        if (header) {

            window.addEventListener('scroll', () => {

                const scroll = window.scrollY;

                if (scroll > 20) {

                    header.classList.add('header__inner--scroll');

                } else {

                    header.classList.remove('header__inner--scroll');

                }

            });

        }

    }



    _menu() {

        const btnMenu = document.querySelector('.header__btn-menu');

        const menuList = document.querySelector('.menu__list');

        const body = document.querySelector('body');



        if (btnMenu) {

            btnMenu.addEventListener('click', () => {

                btnMenu.classList.toggle('header__btn-menu--active');

                body.classList.toggle('lock');

                if (menuList) {

                    menuList.classList.toggle('menu__list--active');

                }

            });

        }



        if (menuList) {

            menuList.addEventListener('click', (e) => {

                const target = e.target;

                if (target.tagName === 'A') {

                    btnMenu.classList.remove('header__btn-menu--active');

                    body.classList.remove('lock');

                    menuList.classList.remove('menu__list--active');

                }

            });

        }



    }



    _lazy() {

        new g({

            elements_selector: '[data-src]',

            class_loaded: '_lazy-loaded',

            use_native: true

        });

    }



    _tabs() {

        const projectButtons = document.querySelectorAll('.projects__buttons-btn');

        const projectItems = document.querySelectorAll('.projects__item');



        if (projectButtons.length) {

            projectButtons.forEach(projectButton => {

                projectButton.addEventListener('click', () => {

                    const button = projectButton.dataset.button;

                    projectButtons.forEach(btn => btn.classList.remove('projects__buttons-btn--active'));

                    projectButton.classList.add('projects__buttons-btn--active');

                    if (projectItems) {

                        projectItems.forEach(item => item.classList.remove('projects__item--active'));

                        document.querySelector(`#${button}`).classList.add('projects__item--active');

                    }

                });

            });

        }





    }



    _maska() {

        mask('[data-mask]');

        const phoneInputs = document.querySelectorAll('[data-mask]');

        if (phoneInputs) {

            phoneInputs.forEach((input) => {

                input.addEventListener('input', () => {

                    if (input.value == '+') input.value = '';

                });

                input.addEventListener('blur', () => {

                    if (input.value == '+') input.value = '';

                });

            });

        }



    }



    _gallery() {

        videoGallery();

    }



    _modal() {
        const closeModal = document.querySelectorAll('.modal__btn');
        const body = document.querySelector('body');

        // --- Модальное окно выбора города ---
        const openModalsCity = document.querySelectorAll('.logo__btn-city');
        const modalCity = document.querySelector('.modal-city');

        if (openModalsCity.length && modalCity) {
            openModalsCity.forEach(openModalCity => {
                openModalCity.addEventListener('click', () => {
                    modalCity.classList.add('modal--active');
                    body.classList.add('lock');
                });
            });

            const modalCityInner = modalCity.querySelector('.modal__inner');
            if (modalCityInner) {
                modalCityInner.addEventListener('click', (e) => e.stopPropagation());
            }
            modalCity.addEventListener('click', removeModal);
        }

        // --- Модальное окно формы ---
        const modalForm = document.querySelector('.modal-form');
        const productNameInput = modalForm?.querySelector('input[name="forma_name"]') ?? null;
        const openModalsForm = document.querySelectorAll('.modal__form-link');

        if (openModalsForm.length && modalForm) {
            openModalsForm.forEach(openModalForm => {
                openModalForm.addEventListener('click', () => {
                    const productName = openModalForm.dataset.name || '';
                    if (productNameInput) productNameInput.value = productName;
                    modalForm.classList.add('modal--active');
                    body.classList.add('lock');
                });
            });

            const modalFormInner = modalForm.querySelector('.modal__inner');
            if (modalFormInner) {
                modalFormInner.addEventListener('click', (e) => e.stopPropagation());
            }
            modalForm.addEventListener('click', removeModal);
        }

        // --- Модальное окно изображения ---
        const modalImg = document.querySelector('.modal-img');
        const projectItemContents = document.querySelectorAll('.projects__item-content');

        if (projectItemContents.length && modalImg) {
            projectItemContents.forEach(projectItemContent => {
                projectItemContent.addEventListener('click', (event) => {
                    const target = event.target;
                    if (target.classList.contains('projects__item-img') || target.classList.contains('projects__item-content')) {
                        const modalImgSrc = projectItemContent.querySelector('.modal__img-link')?.getAttribute('data-src');
                        const imagePreviewElement = document.querySelector('.imagepreview');
                        if (imagePreviewElement && modalImgSrc) {
                            imagePreviewElement.setAttribute('src', modalImgSrc);
                        }
                        modalImg.classList.add('modal--active');
                        body.classList.add('lock');
                    }
                });
            });

            const modalImgInner = modalImg.querySelector('.modal__inner');
            if (modalImgInner) {
                modalImgInner.addEventListener('click', (e) => e.stopPropagation());
            }
            modalImg.addEventListener('click', removeModal);
        }

        // --- Общие кнопки закрытия ---
        closeModal.forEach(modal => modal.addEventListener('click', removeModal));

        // --- Функция закрытия всех модалок ---
        function removeModal() {
            if (modalCity) modalCity.classList.remove('modal--active');
            if (modalForm) modalForm.classList.remove('modal--active');
            if (modalImg) modalImg.classList.remove('modal--active');
            if (body) body.classList.remove('lock');
            if (productNameInput) productNameInput.value = '';
        }

        // --- Закрытие по Escape ---
        window.addEventListener('keydown', (e) => {
            if (e.code === 'Escape') removeModal();
        });
    }



}



document.addEventListener('DOMContentLoaded', () => {
    new Main();
});




document.addEventListener('DOMContentLoaded', function () {

    const geolocationSelect = document.getElementById('geolocation_select');

    const selectItems = geolocationSelect.querySelectorAll('.select__item');

    const selectHead = geolocationSelect.querySelector('.select__head');

    const selectList = geolocationSelect.querySelector('.select__list');

    const selectInput = geolocationSelect.querySelector('input[type="hidden"]');



    // Обработчик клика на элемент списка

    selectItems.forEach(function (item) {

        item.addEventListener('click', function () {

            selectHead.classList.remove('open');

            selectList.style.display = 'none';

            selectHead.textContent = this.textContent;

            selectInput.value = this.getAttribute('data-city-id');

        });

    });



    // Обработчик клика вне области выпадающего списка

    document.addEventListener('click', function (e) {

        if (!geolocationSelect.contains(e.target)) {

            selectHead.classList.remove('open');

            selectList.style.display = 'none';

        }

    });



    const header = document.querySelector(".header");

    const headerInfoblock = document.querySelector(".header__infoblock");



    // Функция для проверки видимости элемента

    function isElementInViewport(el) {

        const rect = el.getBoundingClientRect();

        return (

            rect.top >= 0 &&

            rect.left >= 0 &&

            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&

            rect.right <= (window.innerWidth || document.documentElement.clientWidth)

        );

    }



    // Проверяем видимость элемента при прокрутке страницы

    // window.addEventListener("scroll", function() {

    //     if (!isElementInViewport(header)) {

    //         headerInfoblock.style.display = "block";

    //     } else {

    //         headerInfoblock.style.display = "none";

    //     }

    // });

});



document.addEventListener('DOMContentLoaded', function () {

    const geolocationSelect = document.getElementById('geolocation_select');

    const selectHead = geolocationSelect.querySelector('.select__head');

    const selectList = geolocationSelect.querySelector('.select__list');



    // Обработчик клика на заголовок списка

    selectHead.addEventListener('click', function () {

        if (this.classList.contains('open')) {

            this.classList.remove('open');

            selectList.style.display = 'none';

        } else {

            // Закрываем все открытые списки перед открытием текущего

            const allSelectHeads = document.querySelectorAll('.select__head');

            allSelectHeads.forEach(function (item) {

                item.classList.remove('open');

            });

            const allSelectLists = document.querySelectorAll('.select__list');

            allSelectLists.forEach(function (item) {

                item.style.display = 'none';

            });



            this.classList.add('open');

            selectList.style.display = 'block';

        }

    });



    // Обработчик клика вне области выпадающего списка

    document.addEventListener('click', function (e) {

        if (!geolocationSelect.contains(e.target)) {

            selectHead.classList.remove('open');

            selectList.style.display = 'none';

        }

    });

});





document.addEventListener('DOMContentLoaded', function () {

    const modalBtnCity = document.getElementById('modal__btn-city');

    const geolocationValue = document.getElementById('geolocation_value');



    // Обработчик клика на кнопку modal__btn-city

    modalBtnCity.addEventListener('click', function () {

        const cityId = geolocationValue.value;

        if (cityId) {

            window.location.href = `https://lestnici-pod-klyuch.ru/?city=${cityId}`;

        }

    });

});



document.addEventListener('DOMContentLoaded', function () {

    var forms = document.querySelectorAll('.form');



    forms.forEach(function (form) {

        var submitButton = form.querySelector('.form__btn');

        var spinner = '<div class="spinner-border text-light" role="status"><span class="sr-only"><svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">\n' +

            '    <style>\n' +

            '        .spinner_S1WN {\n' +

            '            animation: spinner_MGfb .8s linear infinite;\n' +

            '            animation-delay: -.8s;\n' +

            '            fill: white; /* Устанавливаем белый цвет заливки */\n' +

            '        }\n' +

            '        .spinner_Km9P {\n' +

            '            animation-delay: -.65s;\n' +

            '            fill: white; /* Устанавливаем белый цвет заливки */\n' +

            '        }\n' +

            '        .spinner_JApP {\n' +

            '            animation-delay: -.5s;\n' +

            '            fill: white; /* Устанавливаем белый цвет заливки */\n' +

            '        }\n' +

            '        @keyframes spinner_MGfb {\n' +

            '            93.75%, 100% {\n' +

            '                opacity: .2;\n' +

            '            }\n' +

            '        }\n' +

            '    </style>\n' +

            '    <circle class="spinner_S1WN" cx="4" cy="12" r="3"/>\n' +

            '    <circle class="spinner_S1WN spinner_Km9P" cx="12" cy="12" r="3"/>\n' +

            '    <circle class="spinner_S1WN spinner_JApP" cx="20" cy="12" r="3"/>\n' +

            '</svg>\n</span></div>';



        form.addEventListener('submit', function (event) {

            event.preventDefault();



            submitButton.disabled = true;

            submitButton.innerHTML = spinner;



            form.submit();

        });

    });

});






