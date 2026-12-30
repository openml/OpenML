<oml:badges xmlns:oml="http://openml.org/openml">
    <?php foreach($badges as $badge){?>
        <oml:badge>
            <oml:id><?php echo xmlEscape($badge['id']); ?></oml:id>
            <oml:name><?php echo xmlEscape($badge['name']); ?></oml:name>
            <oml:rank><?php echo xmlEscape($badge['rank']); ?></oml:rank>
            <oml:description_current><?php echo xmlEscape($badge['description_current']); ?></oml:description_current>
            <oml:description_next><?php echo xmlEscape($badge['description_next']); ?></oml:description_next>
            <oml:image><?php echo xmlEscape($badge['image']); ?></oml:image>
        </oml:badge>
    <?php }?>
</oml:badges>