<oml:reach-progress xmlns:oml="http://openml.org/openml">
    <?php foreach($results as $res){ ?>
        <oml:progresspart>
            <oml:reach><?php echo xmlEscape($res['reach']); ?></oml:reach>
            <oml:likes><?php echo xmlEscape($res['likes']); ?></oml:likes>
            <oml:downloads><?php echo xmlEscape($res['downloads']); ?></oml:downloads>
            <oml:date><?php echo xmlEscape($res['date']); ?></oml:date>
        </oml:progresspart>
    <?php }?>
</oml:reach-progress>