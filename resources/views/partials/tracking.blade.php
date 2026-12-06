<script>
    (function () {
        var CUR = 'BDT';

        function num(n) { n = parseFloat(n); return isNaN(n) ? 0 : Math.round(n * 100) / 100; }
        function ids(items) { return items.map(function (i) { return String(i.id); }); }
        function names(items) { return items.map(function (i) { return i.name || ''; }); }
        function total(items) {
            return num(items.reduce(function (s, i) { return s + num(i.price) * (parseInt(i.qty, 10) || 1); }, 0));
        }
        function count(items) {
            return items.reduce(function (s, i) { return s + (parseInt(i.qty, 10) || 1); }, 0);
        }
        function fbContents(items) {
            return items.map(function (i) {
                return { id: String(i.id), quantity: parseInt(i.qty, 10) || 1, item_price: num(i.price) };
            });
        }
        function gaItems(items) {
            return items.map(function (i) {
                return {
                    item_id: String(i.id),
                    item_name: i.name || '',
                    item_category: i.category || '',
                    price: num(i.price),
                    quantity: parseInt(i.qty, 10) || 1
                };
            });
        }
        function fb(type, event, data, opts) {
            try { if (window.fbq) { opts ? fbq(type, event, data, opts) : fbq(type, event, data); } } catch (e) { }
        }
        function ga(event, params) {
            try { if (window.gtag) { gtag('event', event, params); } } catch (e) { }
        }

        // Data layer items (Google ecommerce format)
        function dlItems(items) {
            return items.map(function (i, idx) {
                var o = {
                    item_id: String(i.id),
                    item_name: i.name || '',
                    price: num(i.price),
                    item_brand: i.brand || '',
                    item_variant: i.variant || '',
                    quantity: parseInt(i.qty, 10) || 1
                };
                if (i.list) { o.index = idx; o.item_list_id = i.list.id; o.item_list_name = i.list.name; }
                return o;
            });
        }

        function dl(event, items, extra) {
            try {
                if (!window.dl) return;
                var v = total(items);
                var eco = { currency: CUR, value: v, items: dlItems(items) };
                if (extra && extra.eco) { for (var k in extra.eco) { eco[k] = extra.eco[k]; } }
                window.dl.push(event, eco, { value: v });
            } catch (e) { }
        }

        function once(key, fn) {
            try {
                if (localStorage.getItem(key)) return;
                localStorage.setItem(key, '1');
            } catch (e) { }
            fn();
        }

        // items = [{ id, name, price, qty, category, brand, variant }]
        window.trk = {
            viewContent: function (items) {
                fb('track', 'ViewContent', {
                    content_ids: ids(items), content_name: names(items).join(', '),
                    content_type: 'product', contents: fbContents(items),
                    currency: CUR, value: total(items)
                });
                ga('view_item', { currency: CUR, value: total(items), items: gaItems(items) });
                dl('view_item', items);
            },
            addToCart: function (items) {
                fb('track', 'AddToCart', {
                    content_ids: ids(items), content_name: names(items).join(', '),
                    content_type: 'product', contents: fbContents(items),
                    currency: CUR, value: total(items)
                });
                ga('add_to_cart', { currency: CUR, value: total(items), items: gaItems(items) });
                dl('add_to_cart', items);
            },
            removeFromCart: function (items) {
                fb('trackCustom', 'RemoveFromCart', {
                    content_ids: ids(items), content_name: names(items).join(', '),
                    content_type: 'product', contents: fbContents(items),
                    currency: CUR, value: total(items)
                });
                ga('remove_from_cart', { currency: CUR, value: total(items), items: gaItems(items) });
                dl('remove_from_cart', items);
            },
            viewCart: function (items) {
                fb('trackCustom', 'ViewCart', {
                    content_ids: ids(items), content_type: 'product', contents: fbContents(items),
                    currency: CUR, value: total(items)
                });
                ga('view_cart', { currency: CUR, value: total(items), items: gaItems(items) });
                dl('view_cart', items);
            },
            initiateCheckout: function (items) {
                fb('track', 'InitiateCheckout', {
                    content_ids: ids(items), content_type: 'product', contents: fbContents(items),
                    currency: CUR, num_items: count(items), value: total(items)
                });
                ga('begin_checkout', { currency: CUR, value: total(items), items: gaItems(items) });
                dl('begin_checkout', items);
            },
            addPaymentInfo: function (items, method) {
                fb('track', 'AddPaymentInfo', {
                    content_ids: ids(items), content_name: names(items).join(', '),
                    content_type: 'product', contents: fbContents(items),
                    currency: CUR, num_items: count(items), value: total(items)
                });
                ga('add_payment_info', {
                    currency: CUR, value: total(items), payment_type: method || '', items: gaItems(items)
                });
                dl('add_payment_info', items, { eco: { payment_type: method || '' } });
            },
            purchase: function (orderId, items, value, extra) {
                  if (window.__later && window.__later.flush) { window.__later.flush(); }
                once('trk_purchase_' + orderId, function () {
                    var v = value != null ? num(value) : total(items);
                    var x = extra || {};

                    fb('track', 'Purchase', {
                        content_ids: ids(items), content_type: 'product', contents: fbContents(items),
                        currency: CUR, num_items: count(items), value: v
                    }, { eventID: 'purchase-' + orderId });

                    ga('purchase', {
                        transaction_id: String(orderId), currency: CUR, value: v,
                        shipping: num(x.shipping), tax: num(x.tax), coupon: x.coupon || '',
                        items: gaItems(items)
                    });

                    if (window.dl) {
                        window.dl.push('purchase', {
                            transaction_id: String(orderId), affiliation: x.affiliation || '',
                            currency: CUR, value: v, tax: num(x.tax), shipping: num(x.shipping),
                            coupon: x.coupon || '', items: dlItems(items)
                        }, { value: v });
                    }
                });
            },
            categoryView: function (categoryId, categoryName, items) {
                fb('trackCustom', 'Category View', {
                    category_id: categoryId, content_category: categoryName || '',
                    content_ids: ids(items), content_name: names(items).join(', '),
                    content_type: 'product', contents: fbContents(items), currency: CUR, value: total(items)
                });
                ga('view_item_list', {
                    item_list_id: String(categoryId), item_list_name: categoryName || '', items: gaItems(items)
                });
                try {
                    var list = { id: String(categoryId), name: categoryName || '' };
                    items.forEach(function (i) { i.list = list; });
                    if (window.dl) {
                        window.dl.push('category_view', {
                            currency: CUR, items: dlItems(items)
                        }, { category_id: categoryId, item_list_id: list.id, item_list_name: list.name });
                    }
                } catch (e) { }
            }
        };
    })();
</script>
