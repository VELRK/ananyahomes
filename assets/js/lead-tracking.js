/*!
 * Ananya Homes lead / CTA event tracking.
 * Records call, WhatsApp, email, directions clicks and successful enquiry/contact
 * form submissions together with the session's traffic source (Google Search,
 * paid, social, referral, direct, UTM tags) and sends them to GA4 (gtag),
 * window.dataLayer (GTM) and the Meta Pixel when those are present.
 */
(function () {
    'use strict';

    if (window.__ahLeadTrackingLoaded) { return; }
    window.__ahLeadTrackingLoaded = true;

    var STORAGE_KEY = 'ah_lead_attribution_v1';
    var ATTR_KEYS = ['traffic_source', 'traffic_medium', 'traffic_channel',
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content',
        'gclid', 'fbclid', 'initial_referrer', 'landing_page', 'device_type'];
    var HIDDEN_FIELDS = {
        lead_traffic_source: 'traffic_source',
        lead_traffic_medium: 'traffic_medium',
        lead_traffic_channel: 'traffic_channel',
        lead_utm_source: 'utm_source',
        lead_utm_medium: 'utm_medium',
        lead_utm_campaign: 'utm_campaign',
        lead_utm_term: 'utm_term',
        lead_utm_content: 'utm_content',
        lead_gclid: 'gclid',
        lead_fbclid: 'fbclid',
        lead_initial_referrer: 'initial_referrer',
        lead_landing_page: 'landing_page',
        lead_device_type: 'device_type'
    };
    var LEAD_FORMS = ['contactForm', 'homeEnquiryForm', 'listingEnquiryForm', 'propertyEnquiryForm'];

    var memoryStore = null;

    function clip(value, max) {
        value = value == null ? '' : String(value);
        max = max || 100;
        return value.length > max ? value.slice(0, max) : value;
    }

    function readStore() {
        try {
            var raw = window.sessionStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return memoryStore;
        }
    }

    function writeStore(data) {
        memoryStore = data;
        try {
            window.sessionStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        } catch (e) { /* storage blocked: keep in memory */ }
    }

    function hostOf(url) {
        try {
            return new URL(url, window.location.href).hostname.toLowerCase().replace(/^(www|m|l|lm)\./, '');
        } catch (e) {
            return '';
        }
    }

    function deviceType() {
        var ua = navigator.userAgent || '';
        var width = Math.min(window.screen && window.screen.width || 0, window.innerWidth || 0) || window.innerWidth || 0;
        if (/iPad|Tablet|PlayBook|Silk/i.test(ua) || (/Android/i.test(ua) && !/Mobile/i.test(ua))) { return 'tablet'; }
        if (/Mobi|iPhone|iPod|Android|Windows Phone|BlackBerry|Opera Mini/i.test(ua)) { return 'mobile'; }
        if (width && width <= 820 && ('ontouchstart' in window) && /Macintosh/i.test(ua)) { return 'tablet'; }
        return 'desktop';
    }

    var SEARCH_ENGINES = [
        [/^(google\.[a-z.]+|.*\.google\.[a-z.]+)$/, 'google'],
        [/(^|\.)bing\.com$/, 'bing'],
        [/(^|\.)yahoo\.[a-z.]+$/, 'yahoo'],
        [/(^|\.)duckduckgo\.com$/, 'duckduckgo'],
        [/(^|\.)yandex\.[a-z.]+$/, 'yandex'],
        [/(^|\.)baidu\.com$/, 'baidu'],
        [/(^|\.)ecosia\.org$/, 'ecosia']
    ];
    var SOCIAL = [
        [/(^|\.)instagram\.com$/, 'instagram'],
        [/(^|\.)(facebook\.com|fb\.com|fb\.me)$/, 'facebook'],
        [/(^|\.)(youtube\.com|youtu\.be)$/, 'youtube'],
        [/(^|\.)(twitter\.com|x\.com|t\.co)$/, 'twitter'],
        [/(^|\.)linkedin\.com$|(^|\.)lnkd\.in$/, 'linkedin'],
        [/(^|\.)pinterest\.[a-z.]+$/, 'pinterest'],
        [/(^|\.)(whatsapp\.com|wa\.me)$/, 'whatsapp'],
        [/(^|\.)threads\.net$/, 'threads']
    ];

    function matchList(host, list) {
        for (var i = 0; i < list.length; i++) {
            if (list[i][0].test(host)) { return list[i][1]; }
        }
        return '';
    }

    function isSocialSource(source) {
        return /^(instagram|facebook|fb|ig|meta|youtube|twitter|x|linkedin|pinterest|whatsapp|threads)$/.test(source);
    }

    function isSearchSource(source) {
        return /^(google|bing|yahoo|duckduckgo|yandex|baidu|ecosia)$/.test(source);
    }

    function channelFor(source, medium) {
        var m = (medium || '').toLowerCase();
        var s = (source || '').toLowerCase();
        var paid = /^(cpc|ppc|paid|paidsearch|paid_search|paid-search|sem|ads)$/.test(m);
        var paidSocial = /^(paid_social|paidsocial|paid-social|social_paid|social-paid)$/.test(m) || (paid && isSocialSource(s));
        if (paidSocial) { return 'Paid Social'; }
        if (paid) { return isSocialSource(s) ? 'Paid Social' : 'Paid Search'; }
        if (/^(display|banner|cpm|cpv)$/.test(m)) { return 'Display'; }
        if (/^(email|e-mail|newsletter)$/.test(m)) { return 'Email'; }
        if (m === 'organic') { return isSocialSource(s) ? 'Organic Social' : 'Organic Search'; }
        if (/^(social|social_network|social-network|sm)$/.test(m) || (isSocialSource(s) && (m === 'referral' || m === ''))) { return 'Organic Social'; }
        if (s === 'direct' || m === 'direct' || m === '(none)') { return 'Direct'; }
        if (isSearchSource(s)) { return 'Organic Search'; }
        return 'Referral';
    }

    function currentParams() {
        var p;
        try { p = new URLSearchParams(window.location.search); } catch (e) { p = { get: function () { return null; } }; }
        function g(name) { var v = p.get(name); return v ? clip(v.trim(), 150) : ''; }
        return {
            utm_source: g('utm_source'),
            utm_medium: g('utm_medium'),
            utm_campaign: g('utm_campaign'),
            utm_term: g('utm_term'),
            utm_content: g('utm_content'),
            gclid: g('gclid'),
            gbraid: g('gbraid'),
            wbraid: g('wbraid'),
            fbclid: g('fbclid')
        };
    }

    function hasCampaignParams(q) {
        return !!(q.utm_source || q.utm_medium || q.utm_campaign || q.utm_term || q.utm_content || q.gclid || q.gbraid || q.wbraid || q.fbclid);
    }

    function buildAttribution(q) {
        var ref = document.referrer || '';
        var refHost = ref ? hostOf(ref) : '';
        var selfHost = window.location.hostname.toLowerCase().replace(/^www\./, '');
        var internal = refHost && refHost === selfHost;
        var source = '';
        var medium = '';

        if (q.utm_source || q.utm_medium) {
            source = (q.utm_source || '').toLowerCase();
            medium = (q.utm_medium || '').toLowerCase();
            if (!source) {
                source = (q.gclid || q.gbraid || q.wbraid) ? 'google' : (q.fbclid ? 'facebook' : '(not set)');
            }
            if (!medium) {
                medium = (q.gclid || q.gbraid || q.wbraid) ? 'cpc' : 'referral';
            }
        } else if (q.gclid || q.gbraid || q.wbraid) {
            source = 'google';
            medium = 'cpc';
        } else if (refHost && !internal) {
            var engine = matchList(refHost, SEARCH_ENGINES);
            var social = matchList(refHost, SOCIAL);
            if (engine) {
                source = engine;
                medium = 'organic';
            } else if (social) {
                source = social;
                medium = q.fbclid && social === 'facebook' ? 'social' : 'social';
            } else {
                source = refHost;
                medium = 'referral';
            }
        } else if (q.fbclid) {
            source = 'facebook';
            medium = 'social';
        } else {
            source = 'direct';
            medium = 'direct';
        }

        return {
            traffic_source: clip(source),
            traffic_medium: clip(medium),
            traffic_channel: channelFor(source, medium),
            utm_source: q.utm_source,
            utm_medium: q.utm_medium,
            utm_campaign: q.utm_campaign,
            utm_term: q.utm_term,
            utm_content: q.utm_content,
            gclid: q.gclid || q.gbraid || q.wbraid,
            fbclid: q.fbclid,
            initial_referrer: ref && !internal ? clip(ref, 300) : '(direct)',
            landing_page: clip(window.location.pathname + window.location.search, 300),
            device_type: deviceType()
        };
    }

    function getAttribution() {
        var q = currentParams();
        var stored = readStore();
        var signature = hasCampaignParams(q) ? JSON.stringify(q) : '';
        if (!stored || typeof stored !== 'object' || !stored.traffic_source) {
            stored = buildAttribution(q);
            stored._campaign = signature;
            writeStore(stored);
        } else if (signature && stored._campaign !== signature) {
            // A new campaign link was opened in this session: refresh the source, keep the first landing page.
            var fresh = buildAttribution(q);
            fresh.landing_page = stored.landing_page;
            fresh.initial_referrer = stored.initial_referrer;
            fresh._campaign = signature;
            stored = fresh;
            writeStore(stored);
        }
        return stored;
    }

    function attributionParams() {
        var a = getAttribution();
        var out = {};
        for (var i = 0; i < ATTR_KEYS.length; i++) {
            out[ATTR_KEYS[i]] = a[ATTR_KEYS[i]] == null ? '' : a[ATTR_KEYS[i]];
        }
        return out;
    }

    function textOf(el) {
        if (!el) { return ''; }
        var t = (el.innerText || el.textContent || '').replace(/\s+/g, ' ').trim();
        if (!t) { t = (el.getAttribute('aria-label') || el.getAttribute('title') || '').trim(); }
        return clip(t, 100);
    }

    function projectName() {
        var path = window.location.pathname;
        var h1 = document.querySelector('h1');
        if (/^\/property\//.test(path) || /^\/plots-in-/.test(path) || /^\/(dtcp|villa|plots)/.test(path)) {
            return h1 ? textOf(h1) : '';
        }
        return '';
    }

    function ctaLocation(el) {
        if (!el || !el.closest) { return 'content'; }
        if (el.closest('.floating-buttons')) { return 'floating_bar'; }
        if (el.closest('.ah-mobile-bar')) { return 'mobile_action_bar'; }
        if (el.closest('header, .header-1, nav.navbar')) { return 'header'; }
        if (el.closest('footer, .footer-brown')) { return 'footer'; }
        if (el.closest('.modal')) { return 'enquiry_modal'; }
        if (el.closest('.banner-slider-wrapper, .banner-section, .banner-slide, [class*="hero"]')) { return 'hero'; }
        var path = window.location.pathname;
        if (/^\/property\//.test(path)) { return 'project_page'; }
        if (/^\/plots-in-/.test(path)) { return 'area_page'; }
        return 'content';
    }

    function pageContext() {
        return {
            page_path: clip(window.location.pathname + window.location.search, 300),
            page_location: clip(window.location.href, 400),
            page_title: clip(document.title, 150),
            project_name: projectName()
        };
    }

    function merge() {
        var out = {};
        for (var i = 0; i < arguments.length; i++) {
            var o = arguments[i] || {};
            for (var k in o) {
                if (Object.prototype.hasOwnProperty.call(o, k)) { out[k] = o[k]; }
            }
        }
        return out;
    }

    function send(eventName, params, pixelEvent) {
        try {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push(merge({ event: eventName }, params));
        } catch (e) { /* ignore */ }
        try {
            if (typeof window.gtag === 'function') {
                window.gtag('event', eventName, merge(params, { transport_type: 'beacon' }));
            }
        } catch (e) { /* ignore */ }
        try {
            if (pixelEvent && typeof window.fbq === 'function') {
                window.fbq('track', pixelEvent, {
                    content_name: params.project_name || params.form_name || eventName,
                    content_category: eventName
                });
            }
        } catch (e) { /* ignore */ }
    }

    function trackClick(eventName, link, extra, pixelEvent) {
        var params = merge({
            cta_location: ctaLocation(link),
            link_text: textOf(link),
            link_url: clip(link.href || link.getAttribute('href') || '', 300)
        }, extra || {}, pageContext(), attributionParams());
        send(eventName, params, pixelEvent);
    }

    function classifyLink(a) {
        var href = (a.getAttribute('href') || '').trim();
        var lower = href.toLowerCase();
        if (lower.indexOf('tel:') === 0) { return 'call_click'; }
        if (/(^|\/\/)(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com|chat\.whatsapp\.com)\//.test(lower) || lower.indexOf('whatsapp://') === 0) { return 'whatsapp_click'; }
        if (lower.indexOf('mailto:') === 0) { return 'email_click'; }
        if (/^https?:\/\/((www\.)?google\.[a-z.]+\/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl|goo\.gl\/maps)/.test(lower)) { return 'directions_click'; }
        if (a.classList && (a.classList.contains('whatsapp') || a.classList.contains('ah-btn-wa')) && lower.indexOf('whatsapp') !== -1) { return 'whatsapp_click'; }
        return '';
    }

    function onClick(e) {
        try {
            var target = e.target;
            if (!target || !target.closest) { return; }
            var link = target.closest('a[href]');
            if (!link) {
                // Floating call button wrapper: the tooltip holds the tel: links, the circle holds one too.
                var wrapper = target.closest('.floating-btn.call');
                if (wrapper) { link = wrapper.querySelector('a[href^="tel:"]'); }
            }
            if (!link) { return; }
            var kind = classifyLink(link);
            if (!kind) { return; }
            var href = link.getAttribute('href') || '';
            if (kind === 'call_click') {
                trackClick(kind, link, { phone_number: href.replace(/^tel:/i, '').trim() }, 'Contact');
            } else if (kind === 'whatsapp_click') {
                trackClick(kind, link, {}, 'Contact');
            } else if (kind === 'email_click') {
                trackClick(kind, link, { email_address: href.replace(/^mailto:/i, '').split('?')[0] }, 'Contact');
            } else {
                trackClick(kind, link, {}, null);
            }
        } catch (err) { /* never block the click */ }
    }

    document.addEventListener('click', onClick, true);
    document.addEventListener('auxclick', function (e) { if (e.button === 1) { onClick(e); } }, true);

    /* ---------- Forms ---------- */

    function leadForms() {
        var forms = [];
        for (var i = 0; i < LEAD_FORMS.length; i++) {
            var f = document.getElementById(LEAD_FORMS[i]);
            if (f) { forms.push(f); }
        }
        return forms;
    }

    function fillHiddenFields(form) {
        var a = getAttribution();
        for (var name in HIDDEN_FIELDS) {
            if (!Object.prototype.hasOwnProperty.call(HIDDEN_FIELDS, name)) { continue; }
            var input = form.querySelector('input[type="hidden"][name="' + name + '"]');
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                form.appendChild(input);
            }
            var v = a[HIDDEN_FIELDS[name]];
            input.value = v == null ? '' : String(v);
        }
        var page = form.querySelector('input[type="hidden"][name="lead_page_path"]');
        if (!page) {
            page = document.createElement('input');
            page.type = 'hidden';
            page.name = 'lead_page_path';
            form.appendChild(page);
        }
        page.value = window.location.pathname + window.location.search;
    }

    function fillAllForms() {
        try { leadForms().forEach(fillHiddenFields); } catch (e) { /* ignore */ }
    }

    function formProject(form) {
        var modalName = form.querySelector('#modal_property_name');
        if (modalName && modalName.value) { return clip(modalName.value); }
        return projectName();
    }

    var lastSubmit = null;
    var lastLeadAt = 0;
    var recentLeads = {};

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || LEAD_FORMS.indexOf(form.id) === -1) { return; }
        try {
            fillHiddenFields(form);
            lastSubmit = { form: form, at: Date.now() };
        } catch (err) { /* ignore */ }
    }, true);

    function isLeadEndpoint(url) {
        return /(^|\/)(enquiry|contact)\/save(\?|$)/.test(String(url || ''));
    }

    function onLeadResponse(url, responseText) {
        try {
            if (!isLeadEndpoint(url)) { return; }
            var json = null;
            try { json = typeof responseText === 'string' ? JSON.parse(responseText) : responseText; } catch (e) { json = null; }
            if (!json || json.success !== true) { return; }
            var form = lastSubmit && (Date.now() - lastSubmit.at < 120000) ? lastSubmit.form : null;
            // A success response with no matching submit (e.g. a repeated request) must not count a second lead.
            if (!form && lastLeadAt && Date.now() - lastLeadAt < 5000) { return; }
            var formId = form ? form.id : (/contact\/save/.test(url) ? 'contactForm' : 'enquiryForm');
            var key = formId + '|' + (json.id || '') + '|' + Math.floor(Date.now() / 3000);
            if (recentLeads[key]) { return; }
            recentLeads[key] = true;
            var names = {
                contactForm: 'Contact form',
                homeEnquiryForm: 'Home page property enquiry',
                listingEnquiryForm: 'Listing page property enquiry',
                propertyEnquiryForm: 'Project page enquiry'
            };
            var params = merge({
                form_id: formId,
                form_name: names[formId] || formId,
                lead_id: json.id ? String(json.id) : '',
                cta_location: form && form.closest && form.closest('.modal') ? 'enquiry_modal' : 'form'
            }, pageContext(), attributionParams());
            if (form) { params.project_name = formProject(form) || params.project_name; }
            send('form_submit', params, null);
            send('generate_lead', params, 'Lead');
            lastLeadAt = Date.now();
            lastSubmit = null;
        } catch (e) { /* ignore */ }
    }

    // jQuery AJAX (used by every lead form) goes through XMLHttpRequest.
    if (window.XMLHttpRequest && XMLHttpRequest.prototype) {
        var origOpen = XMLHttpRequest.prototype.open;
        var origSend = XMLHttpRequest.prototype.send;
        XMLHttpRequest.prototype.open = function (method, url) {
            this.__ahUrl = url;
            return origOpen.apply(this, arguments);
        };
        XMLHttpRequest.prototype.send = function () {
            var xhr = this;
            if (isLeadEndpoint(xhr.__ahUrl)) {
                xhr.addEventListener('load', function () {
                    var body = '';
                    try { body = xhr.responseType === '' || xhr.responseType === 'text' ? xhr.responseText : xhr.response; } catch (e) { body = ''; }
                    onLeadResponse(xhr.__ahUrl, body);
                });
            }
            return origSend.apply(this, arguments);
        };
    }

    if (typeof window.fetch === 'function') {
        var origFetch = window.fetch;
        window.fetch = function (input) {
            var url = typeof input === 'string' ? input : (input && input.url) || '';
            var p = origFetch.apply(this, arguments);
            if (isLeadEndpoint(url)) {
                p.then(function (res) {
                    try { res.clone().text().then(function (t) { onLeadResponse(url, t); }); } catch (e) { /* ignore */ }
                }, function () { /* ignore */ });
            }
            return p;
        };
    }

    getAttribution();
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fillAllForms);
    } else {
        fillAllForms();
    }

    window.ahLeadTracking = {
        getAttribution: function () { return attributionParams(); },
        refreshForms: fillAllForms
    };
})();
