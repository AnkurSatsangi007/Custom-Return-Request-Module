<?php
namespace Vendor\ReturnRequest\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Vendor\ReturnRequest\Model\ReasonFactory;

class AddDefaultReasons implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * @var ReasonFactory
     */
    private $reasonFactory;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param ReasonFactory $reasonFactory
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        ReasonFactory $reasonFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->reasonFactory   = $reasonFactory;
    }

    /**
     * Apply function
     *
     * @return $this
     */
    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        $defaultReasons = [
            'Wrong item received',
            'Damaged / Defective product',
            'Size or fit issues',
            'Changed my mind',
        ];

        foreach ($defaultReasons as $label) {
            /** @var \Vendor\ReturnRequest\Model\Reason $reason */
            $reason = $this->reasonFactory->create();
            $reason->setData([
                'reason' => $label,
                'status' => 'active',
            ]);
            $reason->save();
        }

        $this->moduleDataSetup->getConnection()->endSetup();

        return $this;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies()
    {
        return []; 
    }

    /**
     * @inheritDoc
     */
    public function getAliases()
    {
        return [];
    }
}
