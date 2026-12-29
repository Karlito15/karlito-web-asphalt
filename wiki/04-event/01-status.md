## Priotity Order

Status
    UnblockListener
        - priority :  9000
Progress
    BlueprintListener
        onUpdateBlueprint
        - priority :  8900
        onUpdateFullBlueprint
        - priority :  8800          
Progress
    UpgradeListener
        onUpdateUpgrade
        - priority :  7900
        onUpdateImport
        - priority :  7800
        onUpdateFullUpgrade
        - priority :  7700
        onUpdateFullImport
        - priority :  7600
Garage
    LevelListener
        - priority :  6900
Status
    GoldListener
        - priority :  5900
Progress
    GoldListener
        - priority :  4900
Progress
    EvoListener
        - priority :  3900
Setting
    BrandListener
        - priority :  1900
Garage
    AmountListener
        onUpdateAmount
        - priority :  XXXX
