
public class Tester 
{
	public static void main(String[] args)
	{
		Deck deck = new Deck() ;
		double balance = 50 ;
		
		balance = gameOn(balance, deck) ;
		System.out.printf("Balance : %.2f\n",balance) ;
	}
	
	public static double gameOn(double balance,Deck deck)
	{	
		
		Game a = new Game(balance,deck) ;
		a.calculateRoundValue() ;
		
		
		
		System.out.printf("\n\nRound Value : %d\n", a.roundValue) ;
		
		boolean insurance = false ;
		
		//Player 1st
		Card player1st = a.deck.Draw() ;
		Card[] player = { player1st } ;
		a.player = player ;
		System.out.printf("Player Draws : %s\n",a.player[0].toString()) ;
			
		//DEALER 1st
		Card dealer1st = a.deck.Draw() ;
		Card[] dealer = { dealer1st } ;
		a.dealer = dealer ;
		System.out.printf("Dealer Draws : %s\n",a.dealer[0].toString()) ;
		
		int DealerCount = a.dealerDrawTillStop() ;
				
		//Player 2nd
		Card player2nd = a.deck.Draw() ;
		Card[] player2 = { a.player[0] , player2nd } ;
		a.player = player2 ;
		System.out.printf("Player Draws : %s\n",a.player[1].toString()) ;
		
		//TEST HERE
		//Card[] Test = {new Card(1,Card.sxima.KARDIA) , new Card(1,Card.sxima.KARDIA)} ;
		//a.setPlayer(Test)  ;
		
		int playerCount = a.calculateCount(a.player) ;
		
		if(playerCount == 21)
		{
			System.out.printf("Player Count : %d\nBlackJack\n",playerCount) ;
			a.playerBlackJack = true ;
		}
		else
		{
			System.out.printf("Player Count : %d\n",playerCount) ;
		}
				
				
		//DEALER 2nd
		Card dealer2nd = a.deck.Draw() ;
		Card[] dealer2 = {a.dealer[0] , dealer2nd} ;
		a.dealer = dealer2 ;
		
		if(a.dealer[0].getCount() == 1)
		{
			if(a.deck.trueCount >= 3 && a.playerBlackJack == false)
			{
				System.out.println("Insurance") ;
				insurance = true ;
				a.balance = a.balance - a.roundValue / 2 ;
			}
			else
			{
				insurance = false ;
			}
		}
		
		if (a.calculateCount(dealer2) == 21)
		{
			a.dealerBlackJack = true ;
		}
		
		if (a.calculateCount(dealer2) == 21 || a.playerBlackJack)
		{
			if(insurance && a.dealerBlackJack)
			{
				System.out.println("Dealer has BlackJack") ;
				playerCount = a.calculateCount(a.player) ; 
				a.gameOver(playerCount,21);
				a.balance = a.balance + a.roundValue ;
				return a.balance ;
			}
			else
			{
				if(a.dealerBlackJack)
				{
					System.out.println("Dealer has BlackJack") ;
					playerCount = a.calculateCount(a.player) ; 
					a.gameOver(playerCount,21);
				}
				else
				{
					int dealerCount = a.calculateCount(a.dealer) ; 
					a.gameOver(21,dealerCount);
				}
				
				return a.balance ;
			}
		}
		
		
		
		
		if(a.SplitCondition())
		{
			boolean doubleOnFirst = false ;
			boolean doubleOnSecond = false ;
			int playerCount1 = 0 , playerCount2 = 0 ;
			Game b = new Game(balance,deck);
			System.out.println("Split 1") ;
			int dealerCount = 0 ;
			Card split1Card = a.deck.Draw() ;
			
			Card[] Split1 = {a.player[0],split1Card} ;
			a.player = Split1 ;
			
			
			System.out.println("Player Draws : " + a.player[1].toString()) ;
			playerCount1 = a.calculateCount(a.player) ;
			System.out.println("Player Count : " + playerCount1) ;
			
			//SPLIT 1
			if(a.DoubleCondition())
			{
				System.out.println("Double") ;
				doubleOnFirst = true ;
				Card player3rd = a.deck.Draw() ;
				
				Card[] playerDouble = {a.player[0] , a.player[1], player3rd} ;
				a.player = playerDouble ;
				System.out.printf("Player Draws : %s\n",a.player[2].toString()) ;
				
				playerCount1 = a.calculateCount(a.player) ;
				
				if(playerCount1 <=11 && ( a.player[0].getCount() == 1 || a.player[1].getCount() == 1 || a.player[2].getCount() == 1))
				{
					playerCount1 += 10 ;
				}
				
				System.out.printf("Player Count : %d\n",playerCount1) ;
				
				
			}
			else if(a.HitCondition())
			{
				System.out.println("Hit") ;
				
				do
				{
					
					Card playerCard = a.deck.Draw() ;
					Card[] playerDeck = new Card[a.player.length + 1] ;
					for(int i = 0 ; i < a.player.length ; i++)
					{
						playerDeck[i] = a.player[i] ;
					}
					playerDeck[playerDeck.length - 1] = playerCard ;
					a.player = playerDeck ;
					
					System.out.printf("Player Draws : %s\n",a.player[a.player.length - 1].toString()) ;
					
					playerCount1 = a.calculateCount(a.player) ;
					System.out.printf("Player Count : %d\n",playerCount1) ;
					
				}while(a.HitCondition()) ;
				
			}
			else
			{
				playerCount1 = a.calculateCount(a.player) ;
				System.out.println("Stand") ;
			}
			
			b = a ;
			
			System.out.println("Split 2") ;
			Card split2Card = a.deck.Draw() ;
			
			Card[] Split2 = {a.player[0],split2Card} ;
			a.player = Split2 ;
			
			System.out.println("Player Draws : " + a.player[1].toString()) ;
			playerCount2 = a.calculateCount(a.player) ;
			System.out.println("Player Count : " + playerCount2) ;	
			
			a.setPlayer ( Split2 ) ;
			
			
			//Split 2
			if(a.DoubleCondition())
			{
				
				doubleOnSecond = true ;
				System.out.println("Double") ;
				
				Card player3rd = a.deck.Draw() ;
				
				Card[] playerDouble = {a.player[0] , a.player[1], player3rd} ;
				a.player = playerDouble ;
				System.out.printf("Player Draws : %s\n",a.player[2].toString()) ;
				
				playerCount2 = a.calculateCount(a.player) ;
				
				if(playerCount2 <=11 && ( a.player[0].getCount() == 1 || a.player[1].getCount() == 1 || a.player[2].getCount() == 1))
				{
					playerCount2 += 10 ;
				}
				
				System.out.printf("Player Count : %d\n",playerCount2) ;
				System.out.printf("Dealer Has : %s\n",a.dealer[1].toString()) ;
				
				 dealerCount = a.dealerDrawTillStop() ;
				System.out.printf("Dealer Count : %d\n",dealerCount) ;
				
				if(dealerCount < 17)
				{
					do
					{
						Card dealerCard = a.deck.Draw() ;
						Card[] dealerDeck = new Card[a.dealer.length + 1] ;
						for(int i = 0 ; i < a.dealer.length ; i++)
						{
							dealerDeck[i] = a.dealer[i] ;
						}
						dealerDeck[dealerDeck.length - 1] = dealerCard ;
						a.dealer = dealerDeck ;
						
						System.out.printf("Dealer Draws : %s\n",a.dealer[a.dealer.length - 1].toString()) ;
						
						dealerCount = a.dealerDrawTillStop() ;
						System.out.printf("Dealer Count : %d\n",dealerCount) ;
						
					}while(dealerCount< 17) ;
				}
				
				
				
			}
			else if(a.HitCondition())
			{
				System.out.println("Hit") ;
				
				do
				{
					
					Card playerCard = a.deck.Draw() ;
					Card[] playerDeck = new Card[a.player.length + 1] ;
					for(int i = 0 ; i < a.player.length ; i++)
					{
						playerDeck[i] = a.player[i] ;
					}
					playerDeck[playerDeck.length - 1] = playerCard ;
					a.player = playerDeck ;
					
					System.out.printf("Player Draws : %s\n",a.player[a.player.length - 1].toString()) ;
					
					playerCount2 = a.calculateCount(a.player) ;
					System.out.printf("Player Count : %d\n",playerCount2) ;
					
				}while(a.HitCondition()) ;
				
				
				
				System.out.printf("Dealer Has : %s\n",a.dealer[1].toString()) ;
				
				dealerCount = a.dealerDrawTillStop() ;
				System.out.printf("Dealer Count : %d\n",dealerCount) ;
				
				if(dealerCount < 17)
				{
					do
					{
						Card dealerCard = a.deck.Draw() ;
						Card[] dealerDeck = new Card[a.dealer.length + 1] ;
						for(int i = 0 ; i < a.dealer.length ; i++)
						{
							dealerDeck[i] = a.dealer[i] ;
						}
						dealerDeck[dealerDeck.length - 1] = dealerCard ;
						a.dealer = dealerDeck ;
						
						System.out.printf("Dealer Draws : %s\n",a.dealer[a.dealer.length - 1].toString()) ;
						
						dealerCount = a.dealerDrawTillStop() ;
						System.out.printf("Dealer Count : %d\n",dealerCount) ;
						
					}while(dealerCount< 17) ;
				}
				
				
			}
			else
			{
				
				System.out.println("Stand") ;
				
				System.out.printf("Dealer Has : %s\n",a.dealer[1].toString()) ;
				
				dealerCount = a.dealerDrawTillStop() ;
				System.out.printf("Dealer Count : %d\n",dealerCount) ;
				
				if(dealerCount < 17)
				{
					do
					{
						Card dealerCard = a.deck.Draw() ;
						Card[] dealerDeck = new Card[a.dealer.length + 1] ;
						for(int i = 0 ; i < a.dealer.length ; i++)
						{
							dealerDeck[i] = a.dealer[i] ;
						}
						dealerDeck[dealerDeck.length - 1] = dealerCard ;
						a.dealer = dealerDeck ;
						
						System.out.printf("Dealer Draws : %s\n",a.dealer[a.dealer.length - 1].toString()) ;
						
						dealerCount = a.dealerDrawTillStop() ;
						System.out.printf("Dealer Count : %d\n",dealerCount) ;
						
					}while(dealerCount< 17) ;
				}
				
			}
			
			int split1Val, split2Val ;
			split1Val = a.roundValue ;
			split2Val = a.roundValue ;
			
			if(doubleOnFirst)
			{
				split1Val *= 2 ;
			}
			
			if(doubleOnSecond)
			{
				split2Val *= 2 ;
			}
			
			//Split 1 
			if(playerCount1 > 21)
			{
				//1 Lose
				a.balance -= split1Val ;
			}
			else if(playerCount1 <= 21 && dealerCount > 21)
			{
				//1 Win
				a.balance += split1Val ;
			}
			else
			{
				if(playerCount1 == dealerCount)
				{
					//draw
				}
				else if(playerCount1 > dealerCount)
				{
					//win
					a.balance += split1Val ;
				}
				else
				{
					//lose
					a.balance -= split1Val ;
				}
			}
					
			
			System.out.println("Balance : " + a.balance);
			
			//Split 2
			if(playerCount2 > 21)
			{
				//2 Lose
				a.balance -= split2Val ;
			}
			else if(playerCount2 <= 21 && dealerCount > 21)
			{
				//2 Win
				a.balance += split2Val ;
			}
			else
			{
				if(playerCount2 == dealerCount)
				{
					//draw
				}
				else if(playerCount2 > dealerCount)
				{
					//win
					a.balance += split2Val ;
				}
				else
				{
					//lose
					a.balance -= split2Val ;
				}
			}
			
			return a.balance ;
			
		}
		else if(a.DoubleCondition())
		{
			System.out.println("Double") ;
			a.roundValue *= 2 ;
			
			Card player3rd = a.deck.Draw() ;
			
			Card[] playerDouble = {a.player[0] , a.player[1], player3rd} ;
			a.player = playerDouble ;
			System.out.printf("Player Draws : %s\n",a.player[2].toString()) ;
			
			playerCount = a.calculateCount(a.player) ;
			
			if(playerCount <=11 && ( a.player[0].getCount() == 1 || a.player[1].getCount() == 1 || a.player[2].getCount() == 1))
			{
				playerCount += 10 ;
			}
			
			System.out.printf("Player Count : %d\n",playerCount) ;
			System.out.printf("Dealer Has : %s\n",a.dealer[1].toString()) ;
			
			int dealerCount = a.dealerDrawTillStop() ;
			System.out.printf("Dealer Count : %d\n",dealerCount) ;
			
			if(dealerCount < 17)
			{
				do
				{
					Card dealerCard = a.deck.Draw() ;
					Card[] dealerDeck = new Card[a.dealer.length + 1] ;
					for(int i = 0 ; i < a.dealer.length ; i++)
					{
						dealerDeck[i] = a.dealer[i] ;
					}
					dealerDeck[dealerDeck.length - 1] = dealerCard ;
					a.dealer = dealerDeck ;
					
					System.out.printf("Dealer Draws : %s\n",a.dealer[a.dealer.length - 1].toString()) ;
					
					dealerCount = a.dealerDrawTillStop() ;
					System.out.printf("Dealer Count : %d\n",dealerCount) ;
					
				}while(dealerCount< 17) ;
			}
			
			playerCount = a.calculateCount(a.player) ; 
			dealerCount = a.dealerDrawTillStop() ;
			a.gameOver(playerCount,dealerCount);
			
			return a.balance ;
		}
		else if(a.HitCondition())
		{
			System.out.println("Hit") ;
			
			do
			{
				
				Card playerCard = a.deck.Draw() ;
				Card[] playerDeck = new Card[a.player.length + 1] ;
				for(int i = 0 ; i < a.player.length ; i++)
				{
					playerDeck[i] = a.player[i] ;
				}
				playerDeck[playerDeck.length - 1] = playerCard ;
				a.player = playerDeck ;
				
				System.out.printf("Player Draws : %s\n",a.player[a.player.length - 1].toString()) ;
				
				playerCount = a.calculateCount(a.player) ;
				System.out.printf("Player Count : %d\n",playerCount) ;
				
			}while(a.HitCondition()) ;
			
			
			
			System.out.printf("Dealer Has : %s\n",a.dealer[1].toString()) ;
			
			int dealerCount = a.dealerDrawTillStop() ;
			System.out.printf("Dealer Count : %d\n",dealerCount) ;
			
			if(dealerCount < 17)
			{
				do
				{
					Card dealerCard = a.deck.Draw() ;
					Card[] dealerDeck = new Card[a.dealer.length + 1] ;
					for(int i = 0 ; i < a.dealer.length ; i++)
					{
						dealerDeck[i] = a.dealer[i] ;
					}
					dealerDeck[dealerDeck.length - 1] = dealerCard ;
					a.dealer = dealerDeck ;
					
					System.out.printf("Dealer Draws : %s\n",a.dealer[a.dealer.length - 1].toString()) ;
					
					dealerCount = a.dealerDrawTillStop() ;
					System.out.printf("Dealer Count : %d\n",dealerCount) ;
					
				}while(dealerCount< 17) ;
			}
			
			playerCount = a.calculateCount(a.player) ; 
			dealerCount = a.dealerDrawTillStop() ;
			a.gameOver(playerCount,dealerCount);
			return a.balance ;
		}
		else
		{
			playerCount = a.calculateCount(a.player) ;
			System.out.println("Stand") ;
			
			System.out.printf("Dealer Has : %s\n",a.dealer[1].toString()) ;
			
			int dealerCount = a.dealerDrawTillStop() ;
			System.out.printf("Dealer Count : %d\n",dealerCount) ;
			
			if(dealerCount < 17)
			{
				do
				{
					Card dealerCard = a.deck.Draw() ;
					Card[] dealerDeck = new Card[a.dealer.length + 1] ;
					for(int i = 0 ; i < a.dealer.length ; i++)
					{
						dealerDeck[i] = a.dealer[i] ;
					}
					dealerDeck[dealerDeck.length - 1] = dealerCard ;
					a.dealer = dealerDeck ;
					
					System.out.printf("Dealer Draws : %s\n",a.dealer[a.dealer.length - 1].toString()) ;
					
					dealerCount = a.dealerDrawTillStop() ;
					System.out.printf("Dealer Count : %d\n",dealerCount) ;
					
				}while(dealerCount< 17) ;
			}
			
			playerCount = a.calculateCount(a.player) ; 
			dealerCount = a.dealerDrawTillStop() ;
			a.gameOver(playerCount,dealerCount);
			return a.balance ;
		}
		
		
		
		
		
	}
}
