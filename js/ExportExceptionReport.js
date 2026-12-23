Ext.onReady(function () {
	var form;
	function f(n) { return form.getForm().findField(n); }

	function validate() {
		if (Ext.getCmp('ex_by_dept').checked && !f('ex_dept').getValue()) {
			Ext.Msg.alert('Báo cáo ngoại lệ', 'Vui lòng chọn phòng ban.');
			return false;
		}
		if (Ext.getCmp('ex_by_emp').checked && !f('ex_emp').getValue()) {
			Ext.Msg.alert('Báo cáo ngoại lệ', 'Vui lòng nhập mã nhân viên.');
			return false;
		}
		return true;
	}

	var curY = parseInt(ex_year, 10) || (new Date()).getFullYear();
	var yearArr = [];
	for (var y = curY - 3; y <= curY + 1; y++) yearArr.push([String(y), String(y)]);
	var yearsStore = new Ext.data.SimpleStore({ fields: ['id', 'name'], data: yearArr });
	var monthsStore = new Ext.data.SimpleStore({
		fields: ['id', 'name'],
		data: [['1','1'],['2','2'],['3','3'],['4','4'],['5','5'],['6','6'],['7','7'],['8','8'],['9','9'],['10','10'],['11','11'],['12','12']]
	});

	form = new Ext.FormPanel({
		frame: true,
		title: 'Báo cáo ngoại lệ chấm công',
		width: 300,
		renderTo: 'exportreport',
		bodyStyle: 'padding:5px 5px 0',
		items: [{
			xtype: 'fieldset', title: 'Kỳ báo cáo', autoHeight: true,
			items: [{
				layout: 'column', border: false,
				items: [{
					layout: 'form', labelWidth: 42, border: false,
					items: [{
						xtype: 'combo', name: 'ex_month', fieldLabel: 'Tháng',
						store: monthsStore, valueField: 'id', displayField: 'name',
						typeAhead: true, mode: 'local', triggerAction: 'all',
						emptyText: 'Tháng...', selectOnFocus: true, editable: false,
						value: String(ex_month), width: 52
					}]
				}, {
					layout: 'form', labelWidth: 34, border: false, bodyStyle: 'padding-left: 15px;',
					items: [{
						xtype: 'combo', name: 'ex_year', fieldLabel: 'Năm',
						store: yearsStore, valueField: 'id', displayField: 'name',
						typeAhead: true, mode: 'local', triggerAction: 'all',
						emptyText: 'Năm...', selectOnFocus: true, editable: false,
						value: String(curY), width: 72
					}]
				}]
			}]
		}, {
			xtype: 'fieldset', title: 'Phạm vi xuất', autoHeight: true,
			items: [
			{ layout: 'column', height: 28, border: false, items: [
				{ width: 90, layout: 'form', border: false, items: [{ hideLabel: true, boxLabel: 'Tất cả', xtype: 'radio', name: 'ex_by', id: 'ex_by_all', inputValue: 'all', checked: true }] },
				{ width: 150, layout: 'form', border: false, items: [{ xtype: 'label', text: ' ' }] }
			] },
			{ layout: 'column', height: 28, border: false, items: [
				{ width: 90, layout: 'form', border: false, items: [{ hideLabel: true, boxLabel: 'Phòng ban', xtype: 'radio', name: 'ex_by', id: 'ex_by_dept', inputValue: 'dept' }] },
				{ width: 150, layout: 'form', border: false, items: [{ xtype: 'combo', hideLabel: true, name: 'ex_dept', width: 140, editable: false, disabled: true, mode: 'local', triggerAction: 'all', emptyText: 'Chọn phòng ban', store: ex_depts }] }
			] },
			{ layout: 'column', height: 28, border: false, items: [
				{ width: 90, layout: 'form', border: false, items: [{ hideLabel: true, boxLabel: 'Mã NV', xtype: 'radio', name: 'ex_by', id: 'ex_by_emp', inputValue: 'emp' }] },
				{ width: 150, layout: 'form', border: false, items: [{ xtype: 'textfield', hideLabel: true, name: 'ex_emp', width: 140, disabled: true }] }
			] }]
		}],
		buttons: [{
			text: 'Xuất Excel',
			handler: function () {
				if (!validate()) return;
				var mode = Ext.getCmp('ex_by_dept').checked ? 'dept' : (Ext.getCmp('ex_by_emp').checked ? 'emp' : 'all');
				var params = {
					year: f('ex_year').getValue(),
					month: f('ex_month').getValue(),
					departmentid: mode === 'dept' ? (f('ex_dept').getValue() || 0) : 0,
					userid: mode === 'emp' ? f('ex_emp').getValue() : ''
				};
				window.location = 'ExportExceptionReport_Data.php?' + Ext.urlEncode(params);
			}
		}]
	});

	function toggle() {
		var d = Ext.getCmp('ex_by_dept').checked, e = Ext.getCmp('ex_by_emp').checked;
		f('ex_dept').setDisabled(!d);
		f('ex_emp').setDisabled(!e);
	}
	Ext.getCmp('ex_by_all').on('check', toggle);
	Ext.getCmp('ex_by_dept').on('check', toggle);
	Ext.getCmp('ex_by_emp').on('check', toggle);
});
