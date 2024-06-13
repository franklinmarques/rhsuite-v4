(function ($) {

    "use strict";

    document.addEventListener('DOMContentLoaded', function () {
        let today = new Date(),
            year = today.getFullYear(),
            month = today.getMonth(),
            monthTag = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
            day = today.getDate(),
            days = document.querySelectorAll('#calendar td'),
            selectedDay,
            setDate,
            data = [],
            daysLen = days.length,
            holidays = [
                {'1': 'Ano Novo'},
                {},
                {},
                {'21': 'Tiradentes'},
                {'1': 'Dia do Trabalho', '30': 'Corpus Christi'},
                {},
                {},
                {},
                {'7': 'Independência'},
                {'12': 'Nossa Senhora de Aparecida'},
                {'2': 'Finados', '15': 'Proclamação da República'},
                {'25': 'Natal'},
            ];

// options should like '2014-01-01'
        function Calendar(selector, options) {
            this.options = options;
            this.draw();
        }

        Calendar.prototype.draw = function () {
            this.getCookie('selected_day');
            this.getOptions();
            this.drawDays();
            const that = this,
                reset = document.getElementById('reset'),
                pre = document.getElementsByClassName('pre-button'),
                next = document.getElementsByClassName('next-button');

            pre[0].addEventListener('click', function () {
                that.preMonth();
            });
            next[0].addEventListener('click', function () {
                that.nextMonth();
            });
            reset.addEventListener('click', function () {
                that.reset();
            });
            while (daysLen--) {
                days[daysLen].addEventListener('click', function () {
                    that.clickDay(this);
                });
            }
        };

        Calendar.prototype.drawHeader = function (e) {
            const headDay = document.getElementsByClassName('head-day'),
                headMonth = document.getElementsByClassName('head-month');

            e ? headDay[0].innerHTML = e : headDay[0].innerHTML = day;
            headMonth[0].innerHTML = monthTag[month] + " - " + year;
        };

        Calendar.prototype.drawDays = function () {
            let startDay = new Date(year, month, 1).getDay(),
//      下面表示这个月总共有几天
                nDays = new Date(year, month + 1, 0).getDate(),

                n = startDay;

//      清除原来的样式和日期
            for (let k = 0; k < 42; k++) {
                days[k].innerHTML = '';
                days[k].id = '';
                days[k].className = '';
            }

            for (let i = 1; i <= nDays; i++) {
                days[n].innerHTML = i.toString();
                n++;
            }

            for (let j = 0; j < 42; j++) {
                if (days[j].innerHTML === "") {

                    days[j].id = "disabled";

                } else if (j === day + startDay - 1) {
                    if ((this.options && (month === setDate.getMonth()) && (year === setDate.getFullYear())) || (!this.options && (month === today.getMonth()) && (year === today.getFullYear()))) {
                        this.drawHeader(day);
                        days[j].id = "today";
                    }
                }
                if (selectedDay) {
                    if ((j === selectedDay.getDate() + startDay - 1) && (month === selectedDay.getMonth()) && (year === selectedDay.getFullYear())) {
                        days[j].className = "selected";
                        this.drawHeader(selectedDay.getDate());
                    }
                }
            }
            this.getData();
        };

        Calendar.prototype.clickDay = function (o) {
            const selected = document.getElementsByClassName("selected"),
                len = selected.length;
            let unselect = false;
            let classes = o.className.split(' ');
            if (len !== 0) {
                if (classes.includes('disabled')) {
                    return;
                }
                if (classes.includes('selected')) {
                    unselect = true;
                }
                classes = classes.filter(arrayItem => arrayItem !== 'selected');
                selected[0].className = "";
            }
            if (unselect) {
                selectedDay = undefined;
                this.drawHeader(year === today.getFullYear() && month === today.getMonth() ? today.getDate() : 1);
                this.setCookie('selected_day', -1);
            } else {
                classes.push('selected');
                o.className = classes.join(' ');
                selectedDay = new Date(year, month, o.innerHTML);
                this.drawHeader(parseInt(o.innerHTML));
                this.setCookie('selected_day', 1);
            }
            this.getData();
        };

        Calendar.prototype.preMonth = function () {
            if (month < 1) {
                month = 11;
                year = year - 1;
            } else {
                month = month - 1;
            }
            this.drawHeader(1);
            this.drawDays();
        };

        Calendar.prototype.nextMonth = function () {
            if (month >= 11) {
                month = 0;
                year = year + 1;
            } else {
                month = month + 1;
            }
            this.drawHeader(1);
            this.drawDays();
        };

        Calendar.prototype.getOptions = function () {
            if (this.options) {
                const sets = this.options.split('-');
                setDate = new Date(sets[0], sets[1] - 1, sets[2]);
                day = setDate.getDate();
                year = setDate.getFullYear();
                month = setDate.getMonth();
            }
        };

        Calendar.prototype.reset = function () {
            month = today.getMonth();
            year = today.getFullYear();
            day = today.getDate();
            selectedDay = today;
            this.options = undefined;
            this.drawDays();
        };

        Calendar.prototype.setCookie = function (name, expiredays) {
            let expires;
            if (expiredays) {
                const date = new Date();
                date.setTime(date.getTime() + (expiredays * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toGMTString();
            } else {
                expires = "";
            }
            document.cookie = name + "=" + selectedDay + expires + "; SameSite=Lax; path=/";
        };

        Calendar.prototype.getCookie = function (name) {
            if (document.cookie.length) {
                const arrCookie = document.cookie.split(';'),
                    nameEQ = name + "=";
                let i = 0, cLen = arrCookie.length;
                for (; i < cLen; i++) {
                    let c = arrCookie[i];
                    while (c.charAt(0) === ' ') {
                        c = c.substring(1, c.length);
                    }
                    if (c.indexOf(nameEQ) === 0) {
                        selectedDay = new Date(c.substring(nameEQ.length, c.length));
                    }
                }
            }
        };

        Calendar.prototype.getData = function () {
            const that = this;
            $.ajax({
                url: 'agenda',
                type: 'GET',
                data: {
                    ano: year,
                    mes: month + 1,
                    dia: selectedDay ? selectedDay.getDate() : null
                },
                dataType: 'json',
                success: function (json) {
                    data = json;
                    that.drawEvents(json);
                }
            });
        };

        Calendar.prototype.drawEvents = function (json) {
            let html = '';
            let totalEvents = 0;
            const startDay = new Date(year, month, 1).getDay();

            for (const [dayEvents, events] of Object.entries(json)) {
                let dayUsed = parseInt(dayEvents) - 1 + startDay;
                let classes = days[dayUsed].className.split(' ');
                classes.push('used');
                if (holidays[month][dayEvents]) {
                    classes.push('holiday');
                    days[dayUsed].title = holidays[month][dayEvents];
                } else {
                    $(days[dayUsed]).attr('title', null);
                }
                classes = [...new Set(classes)];
                days[dayUsed].className = classes.join(' ');

                for (const [key, event] of Object.entries(events)) {
                    totalEvents++;
                    html = html + '' +
                        '<li class="list-group-item d-flex flex-column justify-content-between align-items-center">\n' +
                        '                                            <div class="w-100 text-start">\n' +
                        '                                                <h6>' + event.title + '</h6>\n' +
                        '                                                <small>' + event.description + '</small>\n' +
                        '                                            </div>\n' +
                        '                                            <div class="d-flex w-100 mt-2 justify-content-between align-items-end">\n' +
                        '                                                <div class="btn-group btn-group-sm w-auto" role="group">\n' +
                        '                                                    <a href="' + event.url + '" class="btn btn-link" title="Ir para o evento">\n' +
                        '                                                        <i class="fa fa-share"></i></a>\n';
                    if (event.status !== '1') {
                        html = html + '                                               <button type="button" class="btn btn-link text-success"\n' +
                            '                                                            title="Finalizar evento" onclick="finalizarEvento(' + event.id + ')"><i\n' +
                            '                                                                class="fa fa-check"></i></button>\n';
                    } else {
                        html = html + '                                               <button type="button" class="btn btn-link text-secondary"\n' +
                            '                                                            title="Finalizar evento" disabled><i class="fa fa-check"></i></button>\n';
                    }
                    html = html + '                                                    <button type="button" class="btn btn-link text-danger"\n' +
                        '                                                            title="Excluir evento" onclick="excluirEvento(' + event.id + ', \'' + event.title + '\')"><i\n' +
                        '                                                                class="fa fa-times"></i></button>\n' +
                        '                                                </div>\n' +
                        '                                                <span class="badge text-bg-' + (event.status === '1' ? 'secondary' : 'primary') + '">' + event.date + '</span>\n' +
                        '                                            </div>\n' +
                        '                                        </li>\n';
                }
            }
            document.querySelector('#count').innerHTML = totalEvents + ' evento' + (totalEvents === 1 ? '' : 's');
            document.querySelector('#events ul.list-group').innerHTML = html;
        };

        window.getCalendar = () => (selectedDay ? selectedDay : null);

        if (days.length > 0) {
            const calendar = new Calendar();

            window.reloadCalendar = () => calendar.drawDays();
        }

    }, false);

    window.finalizarEvento = id => {
        console.log('A função "finalizarEvento" precisa ser sobrescrita.')
    };

    window.excluirEvento = id => {
        console.log('A função "excluirEvento" precisa ser sobrescrita.')
    };

})(jQuery);
