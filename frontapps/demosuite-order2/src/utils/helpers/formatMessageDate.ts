import moment from 'moment'

const formatMessageDate = (dateString: string): string => {
    const now = moment();
    const inputDate = moment(dateString);
    const diffHours = now.diff(inputDate, 'hours');

    if (diffHours < 2) {
        return inputDate.fromNow(); // "2 minutes ago"
    } else if (inputDate.isSame(now, 'day')) {
        return inputDate.format('h:mma'); // "2:20pm"
    } else if (inputDate.isSame(now, 'week')) {
        return inputDate.format('dddd h:mma'); // "Saturday 2:20pm"
    } else {
        return inputDate.format('h:mma D MMM YYYY'); // "3:42pm 20 Jan 2022"
    }
};

export default formatMessageDate
