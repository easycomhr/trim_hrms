Ext.onReady(function () {
	var locked = false;
	var form;

	function f(n) { return form.getForm().findField(n); }

	function reqParams(action) {
		var mode = Ext.getCmp('mts_by_dept').checked ? 'dept' : (Ext.getCmp('mts_by_emp').checked ? 'emp' : 'all');
		return {
			action: action, year: f('mts_year').getValue(), month: f('mts_month').getValue(),
			departmentid: mode === 'dept' ? (f('mts_dept').getValue() || 0) : 0,
			userid: mode === 'emp' ? f('mts_emp').getValue() : ''
		};
	}

	function validate() {
		if (Ext.getCmp('mts_by_dept').checked && !f('mts_dept').getValue()) { Ext.Msg.alert('Tổng hợp công', 'Vui lòng chọn phòng ban.'); return false; }
		if (Ext.getCmp('mts_by_emp').checked && !f('mts_emp').getValue()) { Ext.Msg.alert('Tổng hợp công', 'Vui lòng nhập mã nhân viên.'); return false; }
		return true;
	}

	function post(action, cb) {
		Ext.Ajax.request({
			url: 'MonthlyTimesheetSummary_Data.php', timeout: 3600000, params: reqParams(action),
			success: function (r) {
				var j;
				try { j = Ext.decode(r.responseText); } catch (e) { j = { success: false, msg: 'Lỗi phản hồi máy chủ.' }; }
				cb(j);
			},
			failure: function () { cb({ success: false, msg: 'Lỗi kết nối máy chủ.' }); }
		});
	}

	function refreshStatus() {
		Ext.Ajax.request({
			url: 'MonthlyTimesheetSummary_Data.php',
			params: { action: 'preview', year: f('mts_year').getValue(), month: f('mts_month').getValue(), departmentid: 0 },
			success: function (r) {
				var j; try { j = Ext.decode(r.responseText); } catch (e) { return; }
				if (!j.success) return;
				locked = !!j.locked;
				Ext.getCmp('mts_status').setText((locked ? 'Kỳ công: ĐÃ KHÓA' : 'Kỳ công: ĐANG MỞ') + ' (' + j.count + ' NV đã tổng hợp)');
				Ext.getCmp('mts_btn_lock').setText(locked ? 'Mở khóa kỳ' : 'Khóa kỳ');
			}
		});
	}

	var deptData = [];
	for (var i = 1; i < mts_depts.length; i++) deptData.push(mts_depts[i]);

	var curY = parseInt(mts_year, 10) || (new Date()).getFullYear();
	var yearArr = [];
	for (var y = curY - 3; y <= curY + 1; y++) yearArr.push([String(y), String(y)]);
	var yearsStore = new Ext.data.SimpleStore({ fields: ['id', 'name'], data: yearArr });
	var monthsStore = new Ext.data.SimpleStore({
		fields: ['id', 'name'],
		data: [['1','1'],['2','2'],['3','3'],['4','4'],['5','5'],['6','6'],['7','7'],['8','8'],['9','9'],['10','10'],['11','11'],['12','12']]
	});

	form = new Ext.FormPanel({
		frame: true, title: 'Tổng hợp công tháng', width: 300, renderTo: 'mtsform',
		bodyStyle: 'padding:5px 5px 0',
		items: [{
			xtype: 'fieldset', title: 'Kỳ công', autoHeight: true,
			items: [{
				layout: 'column', border: false,
				items: [{
					layout: 'form', labelWidth: 42, border: false,
					items: [{
						xtype: 'combo', name: 'mts_month', fieldLabel: 'Tháng',
						store: monthsStore, valueField: 'id', displayField: 'name',
						typeAhead: true, mode: 'local', triggerAction: 'all',
						emptyText: 'Tháng...', selectOnFocus: true, editable: false,
						value: String(mts_month), width: 52,
						listeners: { select: refreshStatus }
					}]
				}, {
					layout: 'form', labelWidth: 34, border: false, bodyStyle: 'padding-left: 15px;',
					items: [{
						xtype: 'combo', name: 'mts_year', fieldLabel: 'Năm',
						store: yearsStore, valueField: 'id', displayField: 'name',
						typeAhead: true, mode: 'local', triggerAction: 'all',
						emptyText: 'Năm...', selectOnFocus: true, editable: false,
						value: String(curY), width: 72,
						listeners: { select: refreshStatus }
					}]
				}]
			}]
		}, {
			xtype: 'fieldset', title: 'Xử lý theo', autoHeight: true,
			items: [
			{ layout: 'column', height: 28, border: false, items: [
				{ width: 90, layout: 'form', border: false, items: [{ hideLabel: true, boxLabel: 'Tất cả', xtype: 'radio', name: 'mts_by', id: 'mts_by_all', inputValue: 'all', checked: true }] },
				{ width: 150, layout: 'form', border: false, items: [{ xtype: 'label', text: ' ' }] }
			] },
			{ layout: 'column', height: 28, border: false, items: [
				{ width: 90, layout: 'form', border: false, items: [{ hideLabel: true, boxLabel: 'Phòng ban', xtype: 'radio', name: 'mts_by', id: 'mts_by_dept', inputValue: 'dept' }] },
				{ width: 150, layout: 'form', border: false, items: [{ xtype: 'combo', hideLabel: true, name: 'mts_dept', width: 140, editable: false, disabled: true, mode: 'local', triggerAction: 'all', emptyText: 'Chọn phòng ban', store: deptData }] }
			] },
			{ layout: 'column', height: 28, border: false, items: [
				{ width: 90, layout: 'form', border: false, items: [{ hideLabel: true, boxLabel: 'Mã NV', xtype: 'radio', name: 'mts_by', id: 'mts_by_emp', inputValue: 'emp' }] },
				{ width: 150, layout: 'form', border: false, items: [{ xtype: 'textfield', hideLabel: true, name: 'mts_emp', width: 140, disabled: true }] }
			] }]
		}, { xtype: 'label', id: 'mts_status', text: '', style: 'font-weight:bold;padding:2px 0 6px;display:block;' }],
		buttons: [{
			text: 'Tổng hợp', disabled: read_only,
			handler: function () {
				if (!validate()) return;
				if (locked) { Ext.Msg.alert('Tổng hợp công', 'Kỳ công đã khóa, không thể tổng hợp lại.'); return; }
				Ext.Msg.confirm('Tổng hợp công', 'Chạy tổng hợp công tháng ' + f('mts_month').getValue() + '/' + f('mts_year').getValue() + '?', function (b) {
					if (b !== 'yes') return;
					Ext.Msg.wait('Đang tổng hợp, vui lòng chờ...', 'Tổng hợp công');
					post('run', function (j) {
						Ext.Msg.hide();
						Ext.Msg.alert('Tổng hợp công', (j.msg || ''));
						refreshStatus();
					});
				});
			}
		}, {
			id: 'mts_btn_lock', text: 'Khóa kỳ', disabled: read_only,
			handler: function () {
				Ext.Ajax.request({
					url: 'MonthlyTimesheetSummary_Data.php',
					params: { action: locked ? 'unlock' : 'lock', year: f('mts_year').getValue(), month: f('mts_month').getValue() },
					success: function (r) {
						var j = Ext.decode(r.responseText);
						Ext.Msg.alert('Kỳ công', j.msg || '');
						refreshStatus();
					}
				});
			}
		}]
	});

	function toggle() {
		var d = Ext.getCmp('mts_by_dept').checked, e = Ext.getCmp('mts_by_emp').checked;
		f('mts_dept').setDisabled(!d);
		f('mts_emp').setDisabled(!e);
	}
	Ext.getCmp('mts_by_all').on('check', toggle);
	Ext.getCmp('mts_by_dept').on('check', toggle);
	Ext.getCmp('mts_by_emp').on('check', toggle);
	refreshStatus();
});
