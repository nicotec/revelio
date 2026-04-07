<?php

namespace Nicotec\EmailingBundle\Util;

use DateInterval;
use DateTimeInterface;
use Exception;
use Nicotec\EmailingBundle\Entity\Campaign;

class QueryStatistical
{
    const UNIT_ALL = 'all';
    const UNIT_HOUR = 'hour';
    const UNIT_DAY = 'day';
    const UNIT_MONTH = 'month';
    const UNIT_YEAR = 'year';

    private ?string $unit = null;
    private int $period = 1;
    private ?int $cache = null;
    private bool $isDateExact = false;
    private ?DateTimeInterface $dateStart = null;
    private ?DateTimeInterface $dateEnd = null;
    private ?Campaign $campaign = null;
    private ?DateTimeInterface $dateStartInterval = null;
    private ?DateTimeInterface $dateEndInterval = null;
    private bool $isProvider = false;
    private bool $isOneResult = false;
    private ?string $fieldNameDate = null;

    public function getCache(): ?int
    {
        return $this->cache;
    }

    public function setCache(?int $minute = null): self
    {
        $this->cache = $minute * 60;

        return $this;
    }

    public function isDateExact(): bool
    {
        return $this->isDateExact;
    }

    public function setIsDateExact(bool $isDateExact): self
    {
        $this->isDateExact = $isDateExact;

        return $this;
    }

    public function getUnit(): ?string
    {
        return $this->unit;
    }

    /**
     * @throws Exception
     */
    public function setUnit(?string $unit): self
    {
        if (!in_array($unit, [self::UNIT_HOUR, self::UNIT_DAY, self::UNIT_MONTH, self::UNIT_YEAR, self::UNIT_ALL])) {
            throw new Exception('unit : ' . $unit . ' not exist');
        }

        $this->unit = $unit;

        return $this;
    }

    public function getPeriod(): int
    {
        return $this->period;
    }

    public function setPeriod(int $period): self
    {
        $this->period = $period;

        return $this;
    }

    public function getDateStart(): ?DateTimeInterface
    {
        return $this->dateStart;
    }

    public function setDateStart(?DateTimeInterface $dateStart): self
    {
        $this->dateStart = $dateStart;

        return $this;
    }

    public function getDateEnd(): ?DateTimeInterface
    {
        return $this->dateEnd;
    }

    public function setDateEnd(?DateTimeInterface $dateEnd): self
    {
        $this->dateEnd = $dateEnd;

        return $this;
    }

    public function getDateStartInterval(): ?DateTimeInterface
    {
        return $this->dateStartInterval;
    }

    private function setDateStartInterval(DateTimeInterface $dateStartInterval): void
    {
        $this->dateStartInterval = $dateStartInterval;
    }

    public function getDateEndInterval(): ?DateTimeInterface
    {
        return $this->dateEndInterval;
    }

    private function setDateEndInterval(DateTimeInterface $dateEndInterval): void
    {
        $this->dateEndInterval = $dateEndInterval;
    }

    public function isProvider(): bool
    {
        return $this->isProvider;
    }

    public function setIsProvider(bool $isProvider): self
    {
        $this->isProvider = $isProvider;

        return $this;
    }

    public function getFieldNameDate(): ?string
    {
        return $this->fieldNameDate;
    }

    public function setFieldNameDate(?string $fieldNameDate): self
    {
        $this->fieldNameDate = $fieldNameDate;

        return $this;
    }

    public function getCampaign(): ?Campaign
    {
        return $this->campaign;
    }

    public function setCampaign(Campaign $campaign): self
    {
        $this->campaign = $campaign;

        return $this;
    }

    public function setIsOneResult(bool $isOneResult = true): self
    {
        $this->isOneResult = $isOneResult;

        return $this;
    }

    public function isOneResult(): bool
    {
        return $this->isOneResult;
    }

    public function execute(): self
    {
        //<<<ini
        if (!$this->getDateStart()) {
            $dateStart = date_create();
            $this->setDateEnd(clone $dateStart);
            $this->setDateStart(clone $dateStart->sub($this->getUnitDateInterval($this->getPeriod())));
//            echo $this->getDateStart()->format('YmdHi') . '-------' . $this->getDateEnd()->format('YmdHi');
//            die;
        }

        if (!$this->getDateEnd()) {
            $this->setDateEnd(date_create());
        }
        //>>>ini

        if ($this->getUnit() === self::UNIT_HOUR) {
            $this->getDateStart()->setTime($this->getDateStart()->format('H'), 0);
            $this->getDateEnd()->setTime($this->getDateEnd()->format('H'), 59);
        }

        if ($this->getUnit() === self::UNIT_DAY) {
            $this->getDateStart()->setTime(0, 0);
            $this->getDateEnd()->setTime(23, 59);
        }

        if ($this->getUnit() === self::UNIT_MONTH) {
            $this->getDateStart()->setDate(
                $this->getDateStart()->format('Y'),
                $this->getDateStart()->format('m'),
                $this->isDateExact ? $this->getDateStart()->format('d') : 1);
            $this->getDateStart()->setTime(0, 0);

            $this->getDateEnd()->setDate(
                $this->getDateEnd()->format('Y'),
                (int)$this->getDateEnd()->format('m') + 1,
                $this->isDateExact ? $this->getDateEnd()->format('d') : 1);
            $this->getDateEnd()->setTime(23, 59);
        }

        if ($this->getUnit() === self::UNIT_YEAR
            || $this->getUnit() === self::UNIT_ALL) {
            $this->getDateStart()->setDate(
                $this->getDateStart()->format('Y'),
                $this->isDateExact ? $this->getDateStart()->format('m') : 1,
                $this->isDateExact ? $this->getDateStart()->format('d') : 1);
            $this->getDateStart()->setTime(0, 0);

            $this->getDateEnd()->setDate(
                (int)$this->getDateEnd()->format('Y') + 1,
                $this->isDateExact ? $this->getDateEnd()->format('m') : 1,
                $this->isDateExact ? $this->getDateEnd()->format('d') : 1);
            $this->getDateEnd()->setTime(23, 59);
        }

        $this->setDateStartInterval(clone $this->getDateStart());
        $this->setDateEndInterval(clone $this->getDateStart());
        $this->getDateEndInterval()->add($this->getUnitDateInterval());

        if (!$this->isDateExact) {
            $this->addDateIntervalAuto();
        }

        return $this;
    }

    public function getLegendFormat(DateTimeInterface $dateStart): ?string
    {
        $dateNow = date_create();

        if ($this->getUnit() === self::UNIT_HOUR) {
            $year = null;

            if ($dateStart->format('Y') !== $dateNow->format('Y')) {
                $year = '/' . $dateStart->format('y');
            }

            if ($dateStart->format('d') === $dateNow->format('d')) {
                return $dateStart->format('H') . ':00';
            } else {
                return $dateStart->format('d') . '/' . $dateStart->format('m') . $year . ' ' . $dateStart->format('H') . ':00';
            }
        }

        if ($this->getUnit() === self::UNIT_DAY) {
            if ($dateStart->format('m') === $dateNow->format('m')) {
                return $dateStart->format('d');
            } else {
                return $dateStart->format('d') . '/' . $dateStart->format('m');
            }
        }

        if ($this->getUnit() === self::UNIT_MONTH) {
            if ($dateStart->format('Y') === $dateNow->format('Y')) {
                return $dateStart->format('m');
            } else {
                return $dateStart->format('m') . ' ' . $dateStart->format('Y');
            }
        }

        if ($this->getUnit() === self::UNIT_YEAR
            || $this->getUnit() === self::UNIT_ALL) {
            return $dateStart->format('Y');
        }

        return null;
    }

    /**
     * @throws Exception
     */
    public function getUnitDateInterval(int $period = 1): DateInterval
    {
        $duration = match ($this->getUnit()) {
            self::UNIT_HOUR => 'PT' . $period . 'H',
            self::UNIT_DAY => 'P' . $period . 'D',
            self::UNIT_MONTH => 'P' . $period . 'M',
            self::UNIT_YEAR => 'P' . $period . 'Y',
            self::UNIT_ALL => 'P10Y',
        };

        return new DateInterval($duration);
    }

    public function addDateIntervalAuto(): void
    {
        $this->getDateStartInterval()->add($this->getUnitDateInterval());
        $this->getDateEndInterval()->add($this->getUnitDateInterval());
    }
}
