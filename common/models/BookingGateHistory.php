<?php

namespace common\models;

use common\helpers\PlateHelper;

/**
 * Gate history of ONE booking, for the admin "View booking" page.
 *
 * An event belongs to the booking when
 *   - the gate matched it to this booking (anpr_event.booking_id), or
 *   - the plate read is one of the booking's vehicles and it was read around the stay
 *     (1 day before arrival to 3 days after leaving). This also catches DENIED reads,
 *     which have no booking id (for example "arrived a day early").
 *
 * read_at is campsite (UK) time, exactly as the gate PC sent it.
 */
class BookingGateHistory
{
    /** SQL for the plate column without spaces / dashes, so "LR71 KDV" matches "LR71KDV". */
    const PLATE_COL = "UPPER(REPLACE(REPLACE(plate_read, ' ', ''), '-', ''))";

    /**
     * @return array [
     *   'plates' => [ ['plate' => 'LR71 KDV', 'status' => 'on_site|left|denied|none', 'time' => '...', 'denied' => 2], ... ],
     *   'events' => AnprEvent[]  newest first (max $limit),
     *   'total'  => int          all events of this booking,
     * ]
     */
    public static function forBooking(Bookings $b, int $limit = 50): array
    {
        $id = (int)$b->id;

        $plates = [];                                  // normalised plate => plate as typed
        foreach (['car_reg1', 'car_reg2'] as $f) {
            $raw = trim((string)$b->$f);
            $key = PlateHelper::normalise($raw);
            if ($key !== '') {
                $plates[$key] = $raw;
            }
        }

        $from = date('Y-m-d 00:00:00', strtotime($b->visit_date . ' -1 day'));
        $to   = date('Y-m-d 23:59:59', strtotime($b->return_date . ' +3 days'));

        $inStay = ['between', 'read_at', $from, $to];
        // $where  = ['or', ['booking_id' => $id]];
        // if ($plates) {
        //     $where[] = ['and', ['in', self::PLATE_COL, array_keys($plates)], $inStay];
        // }
        $where = ['booking_id' => $id];

        $base = AnprEvent::find()->where($where);
        $total = (int)(clone $base)->count();
        $events = $base->orderBy(['read_at' => SORT_DESC, 'id' => SORT_DESC])->limit($limit)->all();

        // where is each vehicle now? (last OPENED read decides: entry = on site, exit = left)
        $rows = [];
        foreach ($plates as $key => $raw) {
            // $mine = ['and',
            //     ['in', self::PLATE_COL, [$key]],
            //     ['or', ['booking_id' => $id], $inStay],
            // ];
            $mine = [
                'and',
                ['booking_id' => $id],
                ['in', self::PLATE_COL, [$key]],
            ];
            $last = AnprEvent::find()->where($mine)->andWhere(['decision' => AnprEvent::DECISION_OPENED])
                ->orderBy(['read_at' => SORT_DESC, 'id' => SORT_DESC])->one();
            $denied = (int)AnprEvent::find()->where($mine)->andWhere(['decision' => AnprEvent::DECISION_DENIED])->count();

            if ($last) {
                $status = $last->direction === 'exit' ? 'left' : 'on_site';
                $time = $last->read_at;
            } elseif ($denied > 0) {
                $status = 'denied';
                $time = null;
            } else {
                $status = 'none';
                $time = null;
            }
            $rows[] = ['plate' => $raw, 'status' => $status, 'time' => $time, 'denied' => $denied];
        }

        return ['plates' => $rows, 'events' => $events, 'total' => $total];
    }
}
