<oml:activity-progress xmlns:oml="http://openml.org/openml">
    <?php foreach($results as $res){ ?>
        <oml:progresspart>
            <oml:activity><?php echo xmlEscape($res['activity']); ?></oml:activity>
            <oml:uploads><?php echo xmlEscape($res['uploads']); ?></oml:uploads>
            <oml:likes><?php echo xmlEscape($res['likes']); ?></oml:likes>
            <oml:downloads><?php echo xmlEscape($res['downloads']); ?></oml:downloads>
            <oml:date><?php echo xmlEscape($res['date']); ?></oml:date>
        </oml:progresspart>
    <?php }?>
</oml:activity-progress>

