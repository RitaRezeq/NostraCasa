package Crypt::OpenPGP::Words;
use strict;

use Crypt::OpenPGP::ErrorHandler;
use base qw( Crypt::OpenPGP::ErrorHandler );

## Biometric word lists as defined in manual for
## PGPFreeware for Windows 6.5.1, Appendix D

## Code based on Mike Dillon's PGPWords.pm

{
    my @WORDS;

    sub encode_hex { $_[0]->encode(pack 'H*', $_[1]) }

    sub encode {
        my $class = shift;
        my($data) = @_;
        my $toggle = 1;
        map { $WORDS[$toggle = !$toggle][$_] } unpack 'C*', $data;
    }

    @WORDS = (

        ## Two-syllable words for encoding odd bytes
        [ qw(
                aardvark       absurd         accrue         acme
                adrift         adult          afflict        ahead
                aimless        Algol          allow          alone
                ammo           ancient        apple          artist
                assume         Athens         atlas          Aztec
                baboon         backfield      backward       banjo
                beaming        bedlamp        beehive        beeswax
                befriend       Belfast        berserk        billiard
                bison          blackjack      blockade       blowtorch
                bluebird       bombast        bookshelf      brackish
                breadline      breakup        brickyard      briefcase
                Burbank        button         buzzard        cement
                chairlift      chatter        checkup        chisel
                choking        chopper        Christmas      clamshell
                classic        classroom      cleanup        clockwork
                cobra          commence       concert        cowbell
                crackdown      cranky         crowfoot       crucial
                crumpled       crusade        cubic          dashboard
                deadbolt       deckhand       dogsled        dragnet
                drainage       dreadful       drifter        dropper
                drumbeat       drunken        Dupont         dwelling
                eating         edict          egghead        eightball
                endorse        endow          enlist         erase
                escape         exceed         eyeglass       eyetooth
                facial         fallout        flagpole       flatfoot
                flytrap        fracture       framework      freedom
                frighten       gazelle        Geiger         glitter
                glucose        goggles        goldfish       gremlin
                guidance       hamlet         hig